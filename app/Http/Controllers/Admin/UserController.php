<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('pengaduans')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function toggleRole($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->$id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role diri sendiri.');
        }

        $user->role = $user->role === 'admin' ? 'siswa' : 'admin';
        $user->save();

        return back()->with('success', "Role {$user->name} berhasil diubah menjadi {$user->role}.");
    }
}
