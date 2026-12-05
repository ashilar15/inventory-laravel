<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\ActivityLog;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Fix Temuan E: catat login pertama setelah registrasi
        try {
            ActivityLog::create([
                'user_id' => $user->id,
                'aktivitas' => 'login',
                'deskripsi' => $user->name . ' login ke aplikasi (setelah registrasi)',
            ]);
        } catch (\Throwable $e) {
            report($e);
        }

        // Fix Temuan F: redirect disesuaikan role, bukan selalu paksa ke /dashboard
        $targetRoute = $user->role === 'admin'
            ? route('dashboard', absolute: false)
            : route('barang.index', absolute: false);

        return redirect($targetRoute);
    }
}
