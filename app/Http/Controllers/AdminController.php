<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Cafe;
use App\Models\MasterAreaType;
use App\Models\MasterCategory;
use App\Models\MasterFacility;
use App\Models\PlatformReport;
use App\Models\ProposalTemplate;
use App\Models\Review;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_cafes' => Cafe::count(),
            'pending_cafes' => Cafe::where('verification_status', 'pending')->count(),
            'verified_cafes' => Cafe::where('verification_status', 'verified')->count(),
            'total_users' => User::count(),
            'organizers' => User::where('role', User::ROLE_ORGANIZER)->count(),
            'cafe_owners' => User::where('role', User::ROLE_CAFE_OWNER)->count(),
            'total_bookings' => Booking::count(),
            'confirmed_bookings' => Booking::whereIn('status', [Booking::STATUS_TERKONFIRMASI, Booking::STATUS_SELESAI])->count(),
            'open_reports' => PlatformReport::whereIn('status', ['baru', 'diproses'])->count(),
            'total_reviews' => Review::count(),
        ];

        $pendingCafes = Cafe::with('owner')->where('verification_status', 'pending')->latest()->take(5)->get();
        $recentBookings = Booking::with(['area.cafe', 'organizer'])->latest()->take(6)->get();
        $recentLogs = AuditLog::latest('created_at')->take(8)->get();

        return view('admin.dashboard', compact('stats', 'pendingCafes', 'recentBookings', 'recentLogs'));
    }

    // ==================== CRUD & VERIFIKASI CAFE ====================
    public function cafes(Request $request)
    {
        $query = Cafe::with(['owner', 'category', 'areas'])->latest();

        if ($status = $request->input('verification_status')) {
            $query->where('verification_status', $status);
        }

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('district', 'like', "%{$q}%");
            });
        }

        $cafes = $query->get();
        $owners = User::where('role', User::ROLE_CAFE_OWNER)->orderBy('name')->get();
        $categories = MasterCategory::orderBy('name')->get();

        return view('admin.cafes', compact('cafes', 'owners', 'categories'));
    }

    public function storeCafe(Request $request)
    {
        $data = $request->validate([
            'owner_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:master_categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'branch_name' => ['nullable', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'distance_km' => ['required', 'numeric', 'min:0.1', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'operating_hours' => ['required', 'string', 'max:60'],
            'verification_status' => ['required', 'in:pending,verified,revision,rejected'],
        ]);

        $cafe = Cafe::create([
            ...$data,
            'verified_at' => $data['verification_status'] === 'verified' ? now() : null,
            'verified_by' => $data['verification_status'] === 'verified' ? $request->user()->id : null,
            'is_active' => true,
        ]);

        AuditService::log($request->user(), 'admin.cafe_created', Cafe::class, $cafe->id, "Admin menambahkan cafe {$cafe->fullName()}.");

        return back()->with('toast_success', "Cafe \"{$cafe->fullName()}\" berhasil ditambahkan.");
    }

    public function updateCafe(Request $request, Cafe $cafe)
    {
        $data = $request->validate([
            'owner_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:master_categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'branch_name' => ['nullable', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'distance_km' => ['required', 'numeric', 'min:0.1', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'operating_hours' => ['required', 'string', 'max:60'],
            'verification_status' => ['required', 'in:pending,verified,revision,rejected'],
            'verification_note' => ['nullable', 'string', 'max:500'],
        ]);

        $cafe->update([
            ...$data,
            'verified_at' => $data['verification_status'] === 'verified' ? ($cafe->verified_at ?? now()) : null,
            'verified_by' => $data['verification_status'] === 'verified' ? $request->user()->id : null,
        ]);

        AuditService::log($request->user(), 'admin.cafe_updated', Cafe::class, $cafe->id, "Admin memperbarui data cafe {$cafe->fullName()}.");

        return back()->with('toast_success', "Data cafe \"{$cafe->fullName()}\" berhasil diperbarui.");
    }

    public function verifyCafe(Request $request, Cafe $cafe)
    {
        $data = $request->validate([
            'verification_status' => ['required', 'in:verified,revision,rejected'],
            'verification_note' => ['nullable', 'string', 'max:500'],
        ]);

        $note = $data['verification_note'] ?? null;

        $cafe->update([
            'verification_status' => $data['verification_status'],
            'verification_note' => $note,
            'verified_at' => $data['verification_status'] === 'verified' ? now() : null,
            'verified_by' => $request->user()->id,
        ]);

        AuditService::notify(
            $cafe->owner_id,
            'Hasil Verifikasi Cafe',
            "Status verifikasi {$cafe->fullName()}: " . strtoupper($data['verification_status']) . ($note ? ". Catatan: {$note}" : ''),
            $data['verification_status'] === 'verified' ? 'ok' : 'warn',
            route('cafe.cafes')
        );

        AuditService::log($request->user(), 'admin.cafe_verified', Cafe::class, $cafe->id, "Verifikasi {$cafe->fullName()} -> {$data['verification_status']}.");

        return back()->with('toast_success', "Status verifikasi {$cafe->fullName()} diperbarui.");
    }

    public function toggleCafeStatus(Request $request, Cafe $cafe)
    {
        $cafe->update(['is_active' => ! $cafe->is_active]);
        AuditService::log($request->user(), 'admin.cafe_toggled', Cafe::class, $cafe->id, ($cafe->is_active ? 'Mengaktifkan' : 'Menonaktifkan') . " cafe {$cafe->fullName()}.");

        return back()->with('toast_success', 'Status aktif cafe diperbarui.');
    }

    public function destroyCafe(Request $request, Cafe $cafe)
    {
        $name = $cafe->fullName();
        $id = $cafe->id;
        $cafe->delete();
        AuditService::log($request->user(), 'admin.cafe_deleted', Cafe::class, $id, "Admin menghapus cafe {$name}.");

        return back()->with('toast_success', "Cafe \"{$name}\" telah dihapus.");
    }

    // ==================== CRUD AKUN PENGGUNA ====================
    public function users(Request $request)
    {
        $query = User::latest();
        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }
        if ($q = trim((string) $request->input('q'))) {
            $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('organization_name', 'like', "%{$q}%"));
        }

        $users = $query->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in([User::ROLE_ORGANIZER, User::ROLE_CAFE_OWNER, User::ROLE_ADMIN])],
            'organization_name' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            ...$data,
            'is_active' => true,
        ]);

        AuditService::log($request->user(), 'admin.user_created', User::class, $user->id, "Admin membuat akun {$user->email} ({$user->role}).");

        return back()->with('toast_success', "Akun {$user->name} berhasil dibuat.");
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in([User::ROLE_ORGANIZER, User::ROLE_CAFE_OWNER, User::ROLE_ADMIN])],
            'organization_name' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $payload = collect($data)->except('password')->toArray();
        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);
        AuditService::log($request->user(), 'admin.user_updated', User::class, $user->id, "Admin memperbarui akun {$user->email}.");

        return back()->with('toast_success', "Akun {$user->name} diperbarui.");
    }

    public function toggleUserStatus(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('toast_error', 'Tidak dapat menonaktifkan akun admin yang sedang login.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        AuditService::log($request->user(), 'admin.user_toggled', User::class, $user->id, ($user->is_active ? 'Mengaktifkan' : 'Menonaktifkan') . " akun {$user->email}.");

        return back()->with('toast_success', "Status akun {$user->name} diperbarui.");
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('toast_error', 'Tidak dapat menghapus akun yang sedang login.');
        }

        $email = $user->email;
        $id = $user->id;
        $user->delete();
        AuditService::log($request->user(), 'admin.user_deleted', User::class, $id, "Admin menghapus akun {$email}.");

        return back()->with('toast_success', "Akun {$email} dihapus.");
    }

    // ==================== CRUD DATA MASTER ====================
    public function masters()
    {
        $categories = MasterCategory::orderBy('name')->get();
        $areaTypes = MasterAreaType::orderBy('name')->get();
        $facilities = MasterFacility::orderBy('name')->get();

        return view('admin.masters', compact('categories', 'areaTypes', 'facilities'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $cat = MasterCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(3)),
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);

        AuditService::log($request->user(), 'admin.master_created', MasterCategory::class, $cat->id, "Menambah kategori cafe: {$cat->name}.");
        return back()->with('toast_success', 'Kategori cafe ditambahkan.');
    }

    public function updateCategory(Request $request, MasterCategory $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $category->update([...$data, 'is_active' => $request->boolean('is_active', true)]);
        return back()->with('toast_success', 'Kategori cafe diperbarui.');
    }

    public function destroyCategory(MasterCategory $category)
    {
        $category->delete();
        return back()->with('toast_success', 'Kategori cafe dihapus.');
    }

    public function storeAreaType(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $type = MasterAreaType::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(3)),
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);

        AuditService::log($request->user(), 'admin.master_created', MasterAreaType::class, $type->id, "Menambah tipe area: {$type->name}.");
        return back()->with('toast_success', 'Tipe area ditambahkan.');
    }

    public function updateAreaType(Request $request, MasterAreaType $areaType)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $areaType->update([...$data, 'is_active' => $request->boolean('is_active', true)]);
        return back()->with('toast_success', 'Tipe area diperbarui.');
    }

    public function destroyAreaType(MasterAreaType $areaType)
    {
        $areaType->delete();
        return back()->with('toast_success', 'Tipe area dihapus.');
    }

    public function storeFacility(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $fac = MasterFacility::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(3)),
            'icon' => $data['icon'] ?? null,
            'is_active' => true,
        ]);

        AuditService::log($request->user(), 'admin.master_created', MasterFacility::class, $fac->id, "Menambah fasilitas standar: {$fac->name}.");
        return back()->with('toast_success', 'Fasilitas standar ditambahkan.');
    }

    public function updateFacility(Request $request, MasterFacility $facility)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $facility->update([...$data, 'is_active' => $request->boolean('is_active', true)]);
        return back()->with('toast_success', 'Fasilitas standar diperbarui.');
    }

    public function destroyFacility(MasterFacility $facility)
    {
        $facility->delete();
        return back()->with('toast_success', 'Fasilitas standar dihapus.');
    }

    // ==================== CRUD TEMPLAT PROPOSAL ====================
    public function templates()
    {
        $templates = ProposalTemplate::latest()->get();
        return view('admin.templates', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $tpl = ProposalTemplate::create([
            ...$data,
            'is_active' => true,
            'created_by' => $request->user()->id,
        ]);

        AuditService::log($request->user(), 'admin.template_created', ProposalTemplate::class, $tpl->id, "Menambah templat proposal: {$tpl->title}.");

        return back()->with('toast_success', 'Templat proposal ditambahkan.');
    }

    public function updateTemplate(Request $request, ProposalTemplate $template)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $template->update([...$data, 'is_active' => $request->boolean('is_active', true)]);
        return back()->with('toast_success', 'Templat proposal diperbarui.');
    }

    public function destroyTemplate(Request $request, ProposalTemplate $template)
    {
        $title = $template->title;
        $id = $template->id;
        $template->delete();
        AuditService::log($request->user(), 'admin.template_deleted', ProposalTemplate::class, $id, "Menghapus templat proposal: {$title}.");
        return back()->with('toast_success', 'Templat proposal dihapus.');
    }

    // ==================== MODERASI ULASAN ====================
    public function reviews()
    {
        $reviews = Review::with(['area.cafe', 'user'])->latest()->get();
        return view('admin.reviews', compact('reviews'));
    }

    public function toggleReviewVisibility(Request $request, Review $review)
    {
        $review->update(['is_visible' => ! $review->is_visible]);
        AuditService::log($request->user(), 'admin.review_moderated', Review::class, $review->id, ($review->is_visible ? 'Menampilkan' : 'Menyembunyikan') . " ulasan #{$review->id}.");
        return back()->with('toast_success', 'Visibilitas ulasan diperbarui.');
    }

    public function destroyReview(Request $request, Review $review)
    {
        $id = $review->id;
        $review->delete();
        AuditService::log($request->user(), 'admin.review_deleted', Review::class, $id, "Admin menghapus ulasan #{$id}.");
        return back()->with('toast_success', 'Ulasan dihapus.');
    }

    // ==================== MONITORING TRANSAKSI & LAPORAN & AUDIT ====================
    public function bookings(Request $request)
    {
        $query = Booking::with(['area.cafe', 'organizer', 'latestPayment'])->latest();
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($cafeId = $request->input('cafe_id')) {
            $query->whereHas('area', fn ($q) => $q->where('cafe_id', (int) $cafeId));
        }

        $bookings = $query->get();
        $cafes = Cafe::orderBy('name')->get();

        return view('admin.bookings', compact('bookings', 'cafes'));
    }

    public function reports()
    {
        $reports = PlatformReport::with(['reporter', 'booking', 'cafe', 'handler'])->latest()->get();
        return view('admin.reports', compact('reports'));
    }

    public function updateReport(Request $request, PlatformReport $report)
    {
        $data = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? null,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        AuditService::notify($report->reporter_id, 'Pembaruan Laporan', "Laporan \"{$report->subject}\" berstatus: {$data['status']}.", 'info');
        AuditService::log($request->user(), 'admin.report_handled', PlatformReport::class, $report->id, "Menangani laporan #{$report->id} -> {$data['status']}.");

        return back()->with('toast_success', 'Laporan berhasil diperbarui.');
    }

    public function destroyReport(PlatformReport $report)
    {
        $report->delete();
        return back()->with('toast_success', 'Laporan dihapus.');
    }

    public function auditLogs()
    {
        $logs = AuditLog::latest('created_at')->limit(100)->get();
        return view('admin.audit-logs', compact('logs'));
    }
}
