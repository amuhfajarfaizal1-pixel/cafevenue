<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\MasterCategory;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class PortalAuthController extends Controller
{
    public function showOrganizerLogin()
    {
        if ($user = Auth::user()) {
            return redirect()->route($user->dashboardRouteName());
        }
        return view('auth.organizer-login');
    }

    public function loginOrganizer(Request $request)
    {
        return $this->attemptRoleLogin($request, User::ROLE_ORGANIZER, 'organizer.login');
    }

    public function showOrganizerRegister()
    {
        if ($user = Auth::user()) {
            return redirect()->route($user->dashboardRouteName());
        }
        return view('auth.organizer-register');
    }

    public function registerOrganizer(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organization_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'organization_name' => $data['organization_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => User::ROLE_ORGANIZER,
            'is_active' => true,
            'password' => $data['password'],
        ]);

        AuditService::log($user, 'user.registered', User::class, $user->id, "Registrasi akun penyelenggara {$user->organization_name}.");

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('organizer.dashboard')
            ->with('toast_success', 'Selamat datang di CafeVenue! Akun penyelenggara Anda siap digunakan.');
    }

    public function showCafeLogin()
    {
        if ($user = Auth::user()) {
            return redirect()->route($user->dashboardRouteName());
        }
        return view('auth.cafe-login');
    }

    public function loginCafe(Request $request)
    {
        return $this->attemptRoleLogin($request, User::ROLE_CAFE_OWNER, 'cafe.login');
    }

    public function showCafeRegister()
    {
        if ($user = Auth::user()) {
            return redirect()->route($user->dashboardRouteName());
        }
        $categories = MasterCategory::where('is_active', true)->orderBy('name')->get();
        return view('auth.cafe-register', compact('categories'));
    }

    public function registerCafe(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(6)],
            'cafe_name' => ['required', 'string', 'max:150'],
            'branch_name' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:master_categories,id'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'distance_km' => ['required', 'numeric', 'min:0.1', 'max:100'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $owner = User::create([
                'name' => $data['name'],
                'organization_name' => $data['cafe_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'role' => User::ROLE_CAFE_OWNER,
                'is_active' => true,
                'password' => $data['password'],
            ]);

            $cafe = Cafe::create([
                'owner_id' => $owner->id,
                'category_id' => $data['category_id'] ?? null,
                'name' => $data['cafe_name'],
                'branch_name' => $data['branch_name'] ?? null,
                'district' => $data['district'],
                'address' => $data['address'],
                'distance_km' => $data['distance_km'],
                'phone' => $data['phone'],
                'verification_status' => 'pending',
                'is_active' => true,
            ]);

            AuditService::log($owner, 'cafe.registered', Cafe::class, $cafe->id, "Pendaftaran mitra cafe baru: {$cafe->fullName()} (menunggu verifikasi admin).");

            foreach (User::where('role', User::ROLE_ADMIN)->pluck('id') as $adminId) {
                AuditService::notify(
                    $adminId,
                    'Pengajuan Cafe Baru',
                    "{$cafe->fullName()} di {$cafe->district} mendaftar dan menunggu verifikasi.",
                    'info',
                    route('admin.cafes')
                );
            }

            return $owner;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('cafe.dashboard')
            ->with('toast_success', 'Akun pengelola dan profil cafe berhasil didaftarkan. Lengkapi area venue sambil menunggu verifikasi admin.');
    }

    public function showAdminLogin()
    {
        if ($user = Auth::user()) {
            return redirect()->route($user->dashboardRouteName());
        }
        return view('auth.admin-login');
    }

    public function loginAdmin(Request $request)
    {
        return $this->attemptRoleLogin($request, User::ROLE_ADMIN, 'admin.login');
    }

    public function logout(Request $request)
    {
        $role = $request->user()?->role;
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(match ($role) {
            User::ROLE_ADMIN => 'admin.login',
            User::ROLE_CAFE_OWNER => 'cafe.login',
            default => 'landing',
        })->with('toast_success', 'Anda telah keluar dari sesi.');
    }

    private function attemptRoleLogin(Request $request, string $expectedRole, string $portalName)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak cocok.',
            ])->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin Platform.',
            ])->onlyInput('email');
        }

        if ($user->role !== $expectedRole) {
            Auth::logout();
            $portalHint = match ($user->role) {
                User::ROLE_ADMIN => 'Portal Login Admin (/admin/login)',
                User::ROLE_CAFE_OWNER => 'Portal Login Pemilik Cafe (/cafe/login)',
                default => 'Portal Login Penyelenggara (/login)',
            };
            return back()->withErrors([
                'email' => "Akun ini terdaftar sebagai {$user->roleLabel()}. Silakan masuk melalui {$portalHint}.",
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        AuditService::log($user, 'auth.login', User::class, $user->id, "Login ke portal {$portalName}.");

        return redirect()->intended(route($user->dashboardRouteName()));
    }
}
