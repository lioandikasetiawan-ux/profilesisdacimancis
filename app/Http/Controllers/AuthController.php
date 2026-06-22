<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role == 1 || $user->role == 2) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat Datang di Panel Management!');
            }

            return redirect()->intended('/')->with('success', 'Selamat Datang kembali!');
        }

        return back()->withErrors([
            'username' => 'Username atau password tidak terdaftar.',
        ])->onlyInput('username');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}
