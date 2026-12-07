<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->role, fn ($q, $v) => $q->where('role', $v))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Bersihkan foto kos milik user sebelum cascade delete
        foreach ($user->kosts as $kost) {
            if ($kost->image) Storage::disk('public')->delete($kost->image);
        }
        $user->delete();

        return back()->with('success', 'Akun pengguna dihapus.');
    }
}
