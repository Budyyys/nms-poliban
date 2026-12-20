<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user = Auth::user();

        $user->name = $request->name;

        if ($request->hasFile('avatar')) {

            if (
                $user->avatar &&
                !str_starts_with($user->avatar, 'http') &&
                Storage::disk('public')->exists($user->avatar)
            ) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $request
                ->file('avatar')
                ->store('avatars', 'public');

        } elseif ($request->boolean('remove_avatar')) {

            if (
                $user->avatar &&
                !str_starts_with($user->avatar, 'http') &&
                Storage::disk('public')->exists($user->avatar)
            ) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = null;
        }

        // Password bersifat opsional — cuma diproses kalau field-nya diisi.
        // Rule 'confirmed' di atas otomatis mencocokkan dengan password_confirmation.
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }

    public function disconnectGoogle()
    {
        $user = Auth::user();

        $user->google_id = null;

        $user->save();

        return back()->with(
            'success',
            'Akun Google berhasil dilepas.'
        );
    }
}