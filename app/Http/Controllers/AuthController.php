<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->role == 'admin') {
                return redirect()->route('dashboard');
            }

            if ($user->role == 'kepala') {
                return redirect()->route('dashboard');
            }
            Auth::logout();
            return redirect('/login')->withErrors([
                'username' => 'Akses tidak diizinkan.',
            ]);
        }
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}