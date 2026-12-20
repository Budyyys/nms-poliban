<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (
        $user &&
        $user->google_id !== null &&
        $user->password === null
        ) {
        return back()
        ->withErrors([
            'email' => 'Akun ini menggunakan Google Sign-In. Silakan login menggunakan Google.'
        ]);
        }
        if (!$user) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Email tidak ditemukan.',
                ]);
        }
        
        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            [
                'email' => $user->email,
            ],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $url = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        Mail::to($user->email)
            ->send(new ResetPasswordMail($url));

        return back()->with(
            'success',
            'Link reset password berhasil dikirim ke email Anda.'
        );
    }
}