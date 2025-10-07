<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    // 🔹 Tampilkan halaman login
    public function index()
    {
        return view('login');
    }

    // 🔹 Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($infologin)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;
            if ($role == 'owner') {
                return redirect()->route('owner');
            } elseif ($role == 'admin') {
                return redirect()->route('admin');
            } elseif ($role == 'kasir') {
                return redirect()->route('kasir');
            } else {
                return redirect()->back()->with('error', 'Role tidak dikenali');
            }
        } else {
            return redirect()->back()->with('error', 'Email atau Password salah');
        }
    }

    // 🔹 Proses logout
    public function logout(Request $request)
    {
        Auth::logout(); // Logout user
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login'); // kembali ke login page
    }
}
