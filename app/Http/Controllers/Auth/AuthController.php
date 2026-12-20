<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Helpers\EmailHelper;

class AuthController extends Controller
{
    //Register method with validation and error handling for existing email
   public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'password' => 'required|min:8',
    ]);

    // Hanya registrasi publik yang dibatasi domain Poliban
    if (!EmailHelper::isAllowedDomain($request->email)) {
        return back()
            ->withInput()
            ->withErrors([
                'email' => 'Registrasi hanya diperbolehkan menggunakan email dari Poliban.'
            ]);
    }

    $existingUser = User::where('email', $request->email)->first();

    if ($existingUser) {

        if ($existingUser->google_id) {

            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Email ini sudah terdaftar menggunakan Google Sign-In. Silakan login menggunakan Google.'
                ]);
        }

        return back()
            ->withInput()
            ->withErrors([
                'email' => 'Email sudah terdaftar.'
            ]);
    }

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user'
    ]);

    return redirect()
        ->route('login')
        ->with(
            'success',
            'Registrasi berhasil. Silakan login.'
        );
}

    // Login method with validation and error handling for Google Sign-In users
    public function login(Request $request)
    {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (
    $user &&
    $user->google_id !== null &&
    $user->password === null
    ) {
    return back()
        ->withInput()
        ->withErrors([
            'email' => 'Akun ini menggunakan Google Sign-In. Silakan login menggunakan Google.'
        ]);
    }

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return $this->redirectByRole();
    }

    return back()
        ->withInput()
        ->withErrors([
            'email' => 'Email atau Password salah.'
        ]);
    }

    public function logout(Request $request)
    {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
    }

    private function redirectByRole()
    {
    $user = Auth::user();
    if (!$user) {
        return redirect('/login');
    }

    return match ($user->role) {
        'user' => redirect()->route(
                'user.dashboard'
            ),
        default => redirect('/dashboard'),
    };
    }
}
