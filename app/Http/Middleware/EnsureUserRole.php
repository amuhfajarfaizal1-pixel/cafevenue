<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route(match ($roles[0] ?? 'organizer') {
                'admin' => 'admin.login',
                'cafe_owner' => 'cafe.login',
                default => 'login',
            });
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Admin Platform.',
            ]);
        }

        if (! in_array($user->role, $roles, true)) {
            return redirect()->route($user->dashboardRouteName())
                ->with('toast_error', 'Anda dialihkan ke dashboard sesuai peran akun Anda.');
        }

        return $next($request);
    }
}
