<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * Redirects user to their role-specific dashboard after login.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return $this->authenticated($request);
    }

    /**
     * Determine the post-login redirect based on the user's role.
     * Single source of truth — do NOT add redirectTo() alongside this.
     */
    protected function authenticated(Request $request): RedirectResponse
    {
        $route = match ($request->user()->role) {
            'owner'    => route('owner.dashboard'),
            'admin'    => route('admin.dashboard'),
            'karyawan' => route('karyawan.absensi'),
            default    => route('home'),
        };

        return redirect()->intended($route);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
