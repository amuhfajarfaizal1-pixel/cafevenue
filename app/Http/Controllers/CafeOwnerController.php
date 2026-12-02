<?php

namespace App\Http\Controllers;

use App\Models\AreaBlock;
use App\Models\Booking;
use App\Models\Cafe;
use App\Models\CafeMenu;
use App\Models\MasterAreaType;
use App\Models\MasterCategory;
use App\Models\MasterFacility;
use App\Models\PlatformReport;
use App\Models\User;
use App\Models\VenueArea;
use App\Models\VenueMessage;
use App\Services\AuditService;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CafeOwnerController extends Controller
{
    public function __construct(private BookingService $bookingService)
    {
    }

    public function dashboard(Request $request)
    {
        $this->bookingService->releaseExpiredHolds();
        $owner = $request->user();

        $cafes = Cafe::with(['areas', 'category'])
            ->where('owner_id', $owner->id)
            ->latest()
            ->get();

        $areaIds = $cafes->flatMap->areas->pluck('id');

        $bookings = Booking::with(['area.cafe', 'latestPayment'])
            ->whereIn('venue_area_id', $areaIds)
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'cafes' => $cafes->count(),
            'verified_cafes' => $cafes->where('verification_status', 'verified')->count(),
            'pending_approval' => Booking::whereIn('venue_area_id', $areaIds)->where('status', Booking::STATUS_MENUNGGU)->count(),
            'pending_dp_verify' => Booking::whereIn('venue_area_id', $areaIds)->where('payment_status', Booking::PAY_MENUNGGU_VERIFIKASI)->count(),
            'confirmed' => Booking::whereIn('venue_area_id', $areaIds)->where('status', Booking::STATUS_TERKONFIRMASI)->count(),
            'unread_messages' => VenueMessage::whereIn('venue_area_id', $areaIds)->whereNull('reply')->count(),
        ];

        return view('cafe.dashboard', compact('cafes', 'bookings', 'stats'));
    }

    public function cafes(Request $request)
    {
        $owner = $request->user();
        $cafes = Cafe::with(['areas.areaType', 'menus', 'category'])
            ->where('owner_id', $owner->id)
            ->latest()
            ->get();

        $categories = MasterCategory::where('is_active', true)->orderBy('name')->get();
        $areaTypes = MasterAreaType::where('is_active', true)->orderBy('name')->get();
        $facilities = MasterFacility::where('is_active', true)->orderBy('name')->get();

        return view('cafe.cafes', compact('cafes', 'categories', 'areaTypes', 'facilities'));
    }

    public function storeCafe(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'branch_name' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:master_categories,id'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'distance_km' => ['required', 'numeric', 'min:0.1', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'bank_name' => ['required', 'string', 'max:80'],
            'bank_account_number' => ['required', 'string', 'max:50'],
            'bank_account_holder' => ['required', 'string', 'max:120'],
            'operating_hours' => ['required', 'string', 'max:60'],
            'venue_rules' => ['nullable', 'string', 'max:2000'],
            'refund_policy' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_theme' => ['nullable', 'integer', 'min:0', 'max:3'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = basename($request->file('photo')->store('cafe-photos', 'local'));
        }

        $cafe = Cafe::create([
            ...$data,
            'owner_id' => $request->user()->id,
            'verification_status' => 'pending',
            'is_active' => true,
        ]);

        AuditService::log($request->user(), 'cafe.created', Cafe::class, $cafe->id, "Menambahkan cabang/cafe baru: {$cafe->fullName()}.");
        foreach (User::where('role', User::ROLE_ADMIN)->pluck('id') as $adminId) {
            AuditService::notify($adminId, 'Verifikasi Cabang Cafe Baru', "{$cafe->fullName()} menunggu verifikasi.", 'info', route('admin.cafes'));
        }

        return back()->with('toast_success', 'Cabang cafe berhasil ditambahkan dan menunggu verifikasi Admin.');
    }

    public function updateCafe(Request $request, Cafe $cafe)
    {
        abort_unless($cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'branch_name' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:master_categories,id'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'distance_km' => ['required', 'numeric', 'min:0.1', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'bank_name' => ['nullable', 'string', 'max:80'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_holder' => ['nullable', 'string', 'max:120'],
            'operating_hours' => ['required', 'string', 'max:60'],
            'venue_rules' => ['nullable', 'string', 'max:2000'],
            'refund_policy' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = basename($request->file('photo')->store('cafe-photos', 'local'));
        }

        $cafe->update($data);

        return back()->with('toast_success', 'Profil cafe berhasil diperbarui langsung.');
    }

    public function storeArea(Request $request, Cafe $cafe)
    {
        abort_unless($cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'area_type_id' => ['nullable', 'exists:master_area_types,id'],
            'name' => ['required', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:5', 'max:5000'],
            'base_price' => ['required', 'integer', 'min:0'],
            'cooperation_scheme' => ['required', 'string', 'max:40'],
            'cooperation_label' => ['required', 'string', 'max:120'],
            'minimum_spend' => ['nullable', 'integer', 'min:0'],
            'dp_percentage' => ['required', 'integer', 'min:10', 'max:100'],
            'dp_deadline_hours' => ['required', 'integer', 'min:6', 'max:168'],
            'operating_hours' => ['nullable', 'string', 'max:60'],
            'facilities' => ['nullable', 'array'],
            'illustration_kind' => ['nullable', 'integer', 'min:0', 'max:3'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? basename($request->file('photo')->store('cafe-photos', 'local'))
            : null;
        unset($data['photo']);

        $area = $cafe->areas()->create([
            ...$data,
            'photo_path' => $photoPath,
            'minimum_spend' => (int) ($data['minimum_spend'] ?? 0),
            'facilities' => $data['facilities'] ?? [],
            'illustration_kind' => (int) ($data['illustration_kind'] ?? 0),
            'is_active' => true,
        ]);

        AuditService::log($request->user(), 'area.created', VenueArea::class, $area->id, "Menambahkan area {$area->name} di {$cafe->fullName()}.");

        return back()->with('toast_success', "Area \"{$area->name}\" berhasil ditambahkan.");
    }

    public function updateArea(Request $request, VenueArea $area)
    {
        abort_unless($area->cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'area_type_id' => ['nullable', 'exists:master_area_types,id'],
            'name' => ['required', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:5', 'max:5000'],
            'base_price' => ['required', 'integer', 'min:0'],
            'cooperation_scheme' => ['required', 'string', 'max:40'],
            'cooperation_label' => ['required', 'string', 'max:120'],
            'minimum_spend' => ['nullable', 'integer', 'min:0'],
            'dp_percentage' => ['required', 'integer', 'min:10', 'max:100'],
            'dp_deadline_hours' => ['required', 'integer', 'min:6', 'max:168'],
            'operating_hours' => ['nullable', 'string', 'max:60'],
            'facilities' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoUpdate = [];
        if ($request->hasFile('photo')) {
            if ($area->photo_path) {
                Storage::disk('local')->delete('cafe-photos/' . basename($area->photo_path));
            }
            $photoUpdate['photo_path'] = basename($request->file('photo')->store('cafe-photos', 'local'));
        }
        unset($data['photo']);

        $area->update([
            ...$data,
            ...$photoUpdate,
            'minimum_spend' => (int) ($data['minimum_spend'] ?? 0),
            'facilities' => $data['facilities'] ?? [],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('toast_success', "Area \"{$area->name}\" berhasil diperbarui (berlaku langsung).");
    }

    public function deleteArea(Request $request, VenueArea $area)
    {
        abort_unless($area->cafe->owner_id === $request->user()->id, 403);
        $area->delete();
        return back()->with('toast_success', 'Area venue dihapus.');
    }

    public function storeMenu(Request $request, Cafe $cafe)
    {
        abort_unless($cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $cafe->menus()->create([...$data, 'is_available' => true]);

        return back()->with('toast_success', 'Menu / paket berhasil ditambahkan.');
    }

    public function deleteMenu(Request $request, CafeMenu $menu)
    {
        abort_unless($menu->cafe->owner_id === $request->user()->id, 403);
        $menu->delete();
        return back()->with('toast_success', 'Menu dihapus.');
    }

    public function bookings(Request $request)
    {
        $this->bookingService->releaseExpiredHolds();
        $areaIds = VenueArea::whereHas('cafe', fn ($q) => $q->where('owner_id', $request->user()->id))->pluck('id');

        $query = Booking::with(['area.cafe', 'payments', 'organizer'])
            ->whereIn('venue_area_id', $areaIds)
            ->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $bookings = $query->get();

        return view('cafe.bookings', compact('bookings'));
    }

    public function approveBooking(Request $request, Booking $booking)
    {
        abort_unless($booking->area->cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'dp_amount' => ['nullable', 'integer', 'min:0'],
            'dp_deadline_hours' => ['nullable', 'integer', 'min:6', 'max:168'],
        ]);

        $this->bookingService->approveBooking(
            $request->user(),
            $booking,
            $data['dp_amount'] ?? null,
            $data['dp_deadline_hours'] ?? null
        );

        return back()->with('toast_success', 'Booking disetujui. Slot ditahan sementara sampai batas pembayaran DP.');
    }

    public function rejectBooking(Request $request, Booking $booking)
    {
        abort_unless($booking->area->cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $this->bookingService->rejectBooking($request->user(), $booking, $data['rejection_reason']);

        return back()->with('toast_success', 'Permintaan booking ditolak dan alasan dikirim ke penyelenggara.');
    }

    public function verifyPaymentValid(Request $request, Booking $booking)
    {
        abort_unless($booking->area->cafe->owner_id === $request->user()->id, 403);

        $payment = $booking->latestPayment;
        if (! $payment) {
            return back()->with('toast_error', 'Belum ada bukti pembayaran yang diunggah.');
        }

        $payment->update([
            'status' => 'valid',
            'verification_note' => 'Bukti transfer DP valid.',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        $booking->update([
            'status' => Booking::STATUS_TERKONFIRMASI,
            'payment_status' => Booking::PAY_TERVERIFIKASI,
        ]);

        AuditService::notify(
            $booking->organizer_id,
            'Booking Terkonfirmasi!',
            "DP untuk \"{$booking->event_name}\" ({$booking->booking_code}) telah diverifikasi. Jadwal venue Anda resmi terkunci.",
            'ok',
            route('organizer.bookings')
        );

        AuditService::log($request->user(), 'payment.verified', Booking::class, $booking->id, "DP {$booking->booking_code} dinyatakan valid & booking terkonfirmasi.");

        return back()->with('toast_success', 'Bukti DP valid! Jadwal venue resmi dikunci (Terkonfirmasi).');
    }

    public function verifyPaymentInvalid(Request $request, Booking $booking)
    {
        abort_unless($booking->area->cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'verification_note' => ['required', 'string', 'max:500'],
        ]);

        if ($payment = $booking->latestPayment) {
            $payment->update([
                'status' => 'tidak_valid',
                'verification_note' => $data['verification_note'],
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
        }

        $booking->update([
            'payment_status' => Booking::PAY_TIDAK_VALID,
        ]);

        AuditService::notify(
            $booking->organizer_id,
            'Bukti Pembayaran Tidak Valid',
            "Bukti DP untuk \"{$booking->event_name}\" belum dapat diverifikasi: {$data['verification_note']}. Silakan unggah ulang.",
            'bad',
            route('organizer.bookings')
        );

        AuditService::log($request->user(), 'payment.invalid', Booking::class, $booking->id, "Bukti DP {$booking->booking_code} ditandai tidak valid: {$data['verification_note']}");

        return back()->with('toast_success', 'Bukti ditandai tidak valid. Penyelenggara diminta mengunggah ulang.');
    }

    public function processRefund(Request $request, Booking $booking)
    {
        abort_unless($booking->area->cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'refund_status' => ['required', 'in:diproses,selesai,ditolak'],
            'refund_amount' => ['required', 'integer', 'min:0'],
            'refund_note' => ['nullable', 'string', 'max:500'],
            'refund_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $proofPath = $booking->refund_proof_path;
        if ($request->hasFile('refund_proof')) {
            $proofPath = $request->file('refund_proof')->store('refund-proofs', 'local');
        }

        $booking->update([
            'refund_status' => $data['refund_status'],
            'refund_amount' => (int) $data['refund_amount'],
            'refund_note' => $data['refund_note'] ?? null,
            'refund_proof_path' => $proofPath,
            'refunded_at' => $data['refund_status'] === 'selesai' ? now() : null,
        ]);

        AuditService::notify(
            $booking->organizer_id,
            'Pembaruan Status Refund',
            "Status refund untuk \"{$booking->event_name}\" diperbarui menjadi: " . strtoupper($data['refund_status']) . '.',
            'info',
            route('organizer.bookings')
        );

        AuditService::log($request->user(), 'booking.refund_updated', Booking::class, $booking->id, "Status refund {$booking->booking_code} -> {$data['refund_status']}.");

        return back()->with('toast_success', 'Catatan refund manual berhasil diperbarui.');
    }

    public function completeBooking(Request $request, Booking $booking)
    {
        abort_unless($booking->area->cafe->owner_id === $request->user()->id, 403);

        if ($booking->status !== Booking::STATUS_TERKONFIRMASI) {
            return back()->with('toast_error', 'Hanya booking terkonfirmasi yang dapat ditandai selesai.');
        }

        $booking->update(['status' => Booking::STATUS_SELESAI]);

        AuditService::notify($booking->organizer_id, 'Acara Selesai', "Terima kasih! Booking \"{$booking->event_name}\" ditandai selesai. Anda dapat memberikan ulasan.", 'ok', route('organizer.bookings'));

        return back()->with('toast_success', 'Booking ditandai selesai.');
    }

    public function calendar(Request $request)
    {
        $owner = $request->user();
        $areas = VenueArea::with('cafe')
            ->whereHas('cafe', fn ($q) => $q->where('owner_id', $owner->id))
            ->get();

        $selectedArea = $areas->firstWhere('id', (int) $request->input('area_id')) ?? $areas->first();

        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $calendar = $selectedArea ? $this->bookingService->getMonthCalendar($selectedArea, $year, $month) : null;

        return view('cafe.calendar', compact('areas', 'selectedArea', 'calendar'));
    }

    public function toggleBlock(Request $request, VenueArea $area)
    {
        abort_unless($area->cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'blocked_date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:200'],
        ]);

        $existing = AreaBlock::where('venue_area_id', $area->id)
            ->whereDate('blocked_date', $data['blocked_date'])
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('toast_success', "Tanggal {$data['blocked_date']} dibuka kembali.");
        }

        $hasHold = Booking::where('venue_area_id', $area->id)
            ->whereDate('event_date', $data['blocked_date'])
            ->whereIn('status', Booking::HOLD_STATUSES)
            ->exists();

        if ($hasHold) {
            return back()->with('toast_error', 'Tanggal ini memiliki booking aktif. Kelola lewat Antrian Booking.');
        }

        AreaBlock::create([
            'venue_area_id' => $area->id,
            'blocked_date' => $data['blocked_date'],
            'reason' => $data['reason'] ?? 'Ditutup oleh pengelola cafe',
            'created_by' => $request->user()->id,
        ]);

        return back()->with('toast_success', "Tanggal {$data['blocked_date']} berhasil diblokir.");
    }

    public function messages(Request $request)
    {
        $areaIds = VenueArea::whereHas('cafe', fn ($q) => $q->where('owner_id', $request->user()->id))->pluck('id');

        $messages = VenueMessage::with(['area.cafe', 'sender'])
            ->whereIn('venue_area_id', $areaIds)
            ->latest()
            ->get();

        return view('cafe.messages', compact('messages'));
    }

    public function replyMessage(Request $request, VenueMessage $message)
    {
        abort_unless($message->area->cafe->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'reply' => ['required', 'string', 'max:1000'],
        ]);

        $message->update([
            'reply' => $data['reply'],
            'replied_by' => $request->user()->id,
            'replied_at' => now(),
        ]);

        AuditService::notify(
            $message->sender_id,
            'Balasan dari Pengelola Cafe',
            "{$message->area->cafe->name} membalas pesan Anda untuk area {$message->area->name}.",
            'info',
            route('organizer.dashboard')
        );

        return back()->with('toast_success', 'Balasan berhasil dikirim ke penyelenggara.');
    }

    public function storeReport(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        PlatformReport::create([
            'reporter_id' => $request->user()->id,
            'subject' => $data['subject'],
            'description' => $data['description'],
            'status' => 'baru',
        ]);

        return back()->with('toast_success', 'Laporan dikirim ke Admin Platform.');
    }
}
