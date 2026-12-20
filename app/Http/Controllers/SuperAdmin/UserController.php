<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan halaman manajemen user
     */
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->role, function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view(
            'superadmin.users.index',
            compact('users')
        );
    }

    /**
     * Menyimpan user baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:superadmin,admin,technician,head-upa,head-network,user',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'User berhasil ditambahkan.'
            );
    }

    /**
     * Update user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role'  => 'required|in:superadmin,admin,technician,head-upa,head-network,user',
        ]);

        $data = [
            'role'  => $request->role,
        ];

        $user->update($data);

        return redirect()
            ->back()
            ->with(
                'success',
                'User berhasil diperbarui.'
            );
    }

    /**
     * Hapus user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        /**
         * Cegah superadmin
         * menghapus akun sendiri
         */
        if ($user->id == Auth::id()) {

            return redirect()
                ->back()
                ->withErrors([
                    'error' =>
                    'Anda tidak dapat menghapus akun yang sedang digunakan.'
                ]);
        }

        $user->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'User berhasil dihapus.'
            );
    }
}