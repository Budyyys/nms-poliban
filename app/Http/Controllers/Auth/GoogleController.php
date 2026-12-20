<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Two\InvalidStateException;
use App\Helpers\EmailHelper;

class GoogleController extends Controller
{
    /**
     * Redirect Google untuk registrasi
     */
    public function registerRedirect()
    {
        session([
            'google_action' => 'register'
        ]);

        return Socialite::driver('google')->redirect();
    }

    /**
     * Redirect Google untuk login
     */
    public function loginRedirect()
    {
        session([
            'google_action' => 'login'
        ]);

        return Socialite::driver('google')->redirect();
    }

    public function connect()
{
    if (!auth()->check()) {
        abort(403);
    }

    session([
        'google_action' => 'connect'
    ]);

    return Socialite::driver('google')->redirect();
}

    /**
     * Callback Google (Register & Login)
     */
    public function callback()
    {
        try {
        $googleUser = Socialite::driver('google')->user();
    } catch (InvalidStateException $e) {

        session()->forget('google_action');

        return redirect()
            ->route('login')
            ->withErrors([
                'google' => 'Proses login Google dibatalkan atau sesi telah berakhir. Silakan coba lagi.'
            ]);
    }

        $action = session('google_action');

        /**
         * REGISTER GOOGLE
         */
        if ($action === 'register') {

    // Hanya email Poliban yang boleh registrasi Google
    if (!EmailHelper::isAllowedDomain($googleUser->email)) {

        session()->forget('google_action');

        return redirect()
            ->route('register')
            ->withErrors([
                'email' => 'Registrasi hanya diperbolehkan menggunakan email Poliban.'
            ]);
    }

    $existingUser = User::where('email', $googleUser->email)
        ->first();

    if ($existingUser) {

        session()->forget('google_action');

        if ($existingUser->google_id) {
            return redirect()
                ->route('register')
                ->withErrors([
                    'email' => 'Email ini sudah terdaftar menggunakan Google Sign-In.'
                ]);
        }

        return redirect()
            ->route('register')
            ->withErrors([
                'email' => 'Email sudah terdaftar.'
            ]);
    }

    User::create([
        'name' => $googleUser->name,
        'email' => $googleUser->email,
        'google_id' => $googleUser->id,
        'avatar' => $googleUser->avatar,
        'password' => null,
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    session()->forget('google_action');

    return redirect()
        ->route('login')
        ->with(
            'success',
            'Registrasi Google berhasil. Silakan login menggunakan Google.'
        );
}

        /**
        * CONNECT GOOGLE
        */
        if ($action === 'connect') {

        $user = auth()->user();

        // Pastikan Google belum dipakai user lain
        $exists = User::where('google_id', $googleUser->id)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($exists) {
            return redirect()
                ->route('profile.edit')
                ->withErrors([
                    'google' => 'Akun Google tersebut sudah digunakan akun lain.'
                ]);
            }

        // Pastikan email Google sama dengan email akun
        if ($user->email !== $googleUser->email) {
            return redirect()
                ->route('profile.edit')
                ->withErrors([
                    'google' => 'Email Google harus sama dengan email akun Anda.'
                ]);
        }

        $user->update([
            'google_id' => $googleUser->id
        ]);

        session()->forget('google_action');

        return redirect()
                ->route('profile.edit')
                ->with('success', 'Akun Google berhasil dihubungkan.');
        }

        /**
         * LOGIN GOOGLE
         */
        $user = User::where('email', $googleUser->email)
            ->where('google_id', $googleUser->id)
            ->first();

        if (!$user) {

            session()->forget('google_action');

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun Google Anda belum terdaftar. Silakan lakukan registrasi terlebih dahulu.'
                ]);
        }

        Auth::login($user);

        session()->forget('google_action');

        return match ($user->role) {
        'user' => redirect()->route(
                'user.dashboard'
            ),
        default => redirect('/dashboard'),
    };
    }
}