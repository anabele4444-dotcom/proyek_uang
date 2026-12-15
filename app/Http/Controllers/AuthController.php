<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return Auth::check() ? redirect('/') : view('login');
    }

    public function register(Request $request)
    {
        $valid = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        // role SELALU 'user' (tidak diambil dari input)
        $user = User::create([
            'username' => $valid['username'],
            'password' => $valid['password'],
            'role'     => 'user',
        ]);
        $user->buatDataAwal();

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json(['success' => true], 201);
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($cred)) {
            return response()->json(['message' => 'Username atau password salah'], 401);
        }

        $request->session()->regenerate();
        return response()->json(['success' => true]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['success' => true]);
    }
}
