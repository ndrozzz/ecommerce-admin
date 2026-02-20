<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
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
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // PROSES LOGIN
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // =====================
        // LOG AKTIVITAS LOGIN
        // =====================
        ActivityLog::create([
            'user_id'    => $user->id,
            'activity'   => 'Login ke sistem',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // ===============================
        // FLOWCHART LOGIN BERDASARKAN ROLE
        // ===============================
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        // JIKA ROLE TIDAK VALID
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'email' => 'Role akun tidak valid.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // =====================
        // LOG AKTIVITAS LOGOUT
        // =====================
        if ($user) {
            ActivityLog::create([
                'user_id'    => $user->id,
                'activity'   => 'Logout dari sistem',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // LANGSUNG KE LANDING PAGE
        return redirect()->route('welcome');
    }
}
