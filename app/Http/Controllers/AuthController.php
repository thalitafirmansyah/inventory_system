<?php
// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ================= LOGIN =================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && md5($request->password) === $user->password) {
            session(['user' => [
                'id' => $user->id,
                'username' => $user->username,
                'nama_lengkap' => $user->nama_lengkap,
                'role' => $user->role
            ]]);

            if ($user->role == 'admin') {
                return redirect('/admin/dashboard');
            } else {
                return redirect('/petugas/dashboard');
            }
        }

        return back()->with('error', 'Username atau password salah!');
    }

    // ================= REGISTER (TAMBAHAN DOANG) =================
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => md5($request->password), // disamain sama login kamu
            'role' => 'petugas' // default aman
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat!');
    }

    // ================= LOGOUT =================
    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }
}

