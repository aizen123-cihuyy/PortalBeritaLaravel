<?php

namespace App\Http\Controllers\Penulis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('penulis.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string', // Validasi username
            'password' => 'required|string', // Validasi password
        ]);
    
        if (Auth::guard('penulis')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/penulis/dashboard');
        }
    
        return back()->withErrors([
            'username' => 'Username atau password salah', // Pesan error disesuaikan
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('penulis')->logout();      
        return redirect('/penulis/login');
    }
}