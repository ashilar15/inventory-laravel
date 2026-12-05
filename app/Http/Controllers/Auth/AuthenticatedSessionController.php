<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\ActivityLog;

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
        $request->authenticate();

        $request->session()->regenerate();

        try {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'aktivitas' => 'login',
                'deskripsi' => Auth::user()->name . ' login ke aplikasi',
            ]);
        } catch (\Throwable $e) {
            report($e); // gagal catat log tidak boleh menggagalkan proses login
        }

        // Redirect default disesuaikan role, bukan selalu ke /dashboard (admin-only)
        $defaultRoute = Auth::user()->role === 'admin'
            ? route('dashboard', absolute: false)
            : route('barang.index', absolute: false);

        return redirect()->intended($defaultRoute);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        $namaUser = Auth::user()->name;

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        try {
            ActivityLog::create([
                'user_id' => $userId,
                'aktivitas' => 'logout',
                'deskripsi' => $namaUser . ' logout dari aplikasi',
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
        return redirect('/');
    }
}
