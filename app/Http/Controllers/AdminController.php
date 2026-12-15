<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function page()
    {
        return view('admin');
    }

    // GET /admin/users
    public function index()
    {
        return User::select('id', 'username', 'role', 'created_at')->orderBy('id')->get();
    }

    // PUT /admin/users/{user}/role   {role}
    public function changeRole(Request $request, User $user)
    {
        $v = $request->validate(['role' => 'required|in:admin,user']);

        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Tidak bisa mengubah role akun sendiri'], 422);
        }
        $user->update(['role' => $v['role']]);
        return response()->json(['success' => true]);
    }

    // DELETE /admin/users/{user}  (buku, kategori, cashflow ikut terhapus via cascade)
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Tidak bisa menghapus akun sendiri'], 422);
        }
        $user->delete();
        return response()->json(['success' => true]);
    }
}
