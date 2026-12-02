<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Cafe;
use App\Models\MasterAreaType;
use App\Models\MasterFacility;
use App\Models\VenueArea;
use App\Services\BookingService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function __construct(private BookingService $bookingService)
    {
    }

    public function landing()
    {
        $this->bookingService->releaseExpiredHolds();

        $featuredAreas = VenueArea::query()
            ->with(['cafe', 'areaType', 'reviews'])
            ->where('is_active', true)
            ->whereHas('cafe', fn ($q) => $q->where('is_active', true)->where('verification_status', 'verified'))
            ->take(4)
            ->get();

        $stats = [
            'cafes' => Cafe::where('is_active', true)->where('verification_status', 'verified')->count(),
            'areas' => VenueArea::where('is_active', true)->whereHas('cafe', fn ($q) => $q->where('is_active', true)->where('verification_status', 'verified'))->count(),
            'bookings' => Booking::whereIn('status', [Booking::STATUS_TERKONFIRMASI, Booking::STATUS_SELESAI])->count(),
        ];

        return view('public.landing', compact('featuredAreas', 'stats'));
    }

    public function catalog(Request $request)
    {
        $this->bookingService->releaseExpiredHolds();

        $filterDate = $request->input('date');

        // Filter tingkat AREA (harga, kapasitas, tipe, fasilitas, skema).
        $areaFilter = function ($q) use ($request) {
            $q->where('is_active', true);

            if ($maxPrice = $request->input('max_price')) {
                $q->where('base_price', '<=', (int) $maxPrice);
            }
            if ($minCap = $request->input('min_capacity')) {
                $q->where('capacity', '>=', (int) $minCap);
            }
            if ($scheme = $request->input('scheme')) {
                $q->where('cooperation_scheme', 'like', "%{$scheme}%");
            }
            if ($areaTypeId = $request->input('area_type_id')) {
                $q->where('area_type_id', (int) $areaTypeId);
            }
            if ($facility = $request->input('facility')) {
                $q->where('facilities', 'like', "%{$facility}%");
            }
        };

        $query = Cafe::query()
            ->with(['category', 'areas' => $areaFilter, 'areas.areaType', 'areas.reviews'])
            ->where('is_active', true)
            ->where('verification_status', 'verified')
            ->whereHas('areas', $areaFilter);

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('branch_name', 'like', "%{$q}%")
                    ->orWhere('district', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%");
            });
        }

        if ($maxKm = $request->input('max_distance')) {
            $query->where('distance_km', '<=', (float) $maxKm);
        }

        $cafes = $query->orderBy('name')->get();

        $cafes->each(function (Cafe $cafe) use ($filterDate) {
            $areas = $cafe->areas;
            $cafe->area_count = $areas->count();
            $cafe->min_price = (int) $areas->min('base_price');
            $cafe->max_capacity = (int) $areas->max('capacity');
            $ratings = $areas->map(fn (VenueArea $a) => $a->averageRating())->filter();
            $cafe->avg_rating = $ratings->isNotEmpty() ? round((float) $ratings->avg(), 1) : null;
            $cafe->cover = $cafe->photo_path ?: optional($areas->first(fn ($a) => $a->photo_path))->photo_path;
            $cafe->available_count = $filterDate
                ? $areas->filter(fn (VenueArea $a) => ! $this->bookingService->isDateBusy($a->id, $filterDate))->count()
                : $areas->count();
        });

        if ($filterDate) {
            $cafes = $cafes->sortByDesc('available_count')->values();
        }

        $areaTypes = MasterAreaType::where('is_active', true)->orderBy('name')->get();
        $facilities = MasterFacility::where('is_active', true)->orderBy('name')->get();

        return view('public.catalog', compact('cafes', 'areaTypes', 'facilities', 'filterDate'));
    }

    public function showCafe(Request $request, Cafe $cafe)
    {
        $this->bookingService->releaseExpiredHolds();

        $user = $request->user();
        $canPreview = $user && ($user->isAdmin() || ($user->isCafeOwner() && $cafe->owner_id === $user->id));

        if ((! $cafe->is_active || $cafe->verification_status !== 'verified') && ! $canPreview) {
            abort(404);
        }

        $cafe->load([
            'category',
            'menus' => fn ($q) => $q->where('is_available', true),
            'areas' => fn ($q) => $q->where('is_active', true),
            'areas.areaType',
            'areas.reviews',
        ]);

        $filterDate = $request->input('date');
        $cafe->areas->each(function (VenueArea $area) use ($filterDate) {
            $area->is_busy_on_date = $filterDate
                ? $this->bookingService->isDateBusy($area->id, $filterDate)
                : false;
        });

        $reviews = $cafe->areas->flatMap(fn (VenueArea $a) => $a->reviews)->sortByDesc('created_at')->values();

        return view('public.cafe-detail', compact('cafe', 'filterDate', 'reviews'));
    }

    public function showVenue(Request $request, VenueArea $area)
    {
        $this->bookingService->releaseExpiredHolds();

        $area->load(['cafe.menus' => fn ($q) => $q->where('is_available', true), 'cafe.category', 'areaType', 'reviews']);

        if (! $area->is_active || ! $area->cafe->is_active || $area->cafe->verification_status !== 'verified') {
            $user = $request->user();
            $canPreview = $user && ($user->isAdmin() || ($user->isCafeOwner() && $area->cafe->owner_id === $user->id));
            if (! $canPreview) {
                abort(404);
            }
        }

        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        $calendar = $this->bookingService->getMonthCalendar($area, $year, $month);
        $selectedDate = $request->input('date');

        return view('public.venue-detail', compact('area', 'calendar', 'selectedDate'));
    }

    public function offline()
    {
        return view('public.offline');
    }
}
