<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Proses pengecekan login
    public function login(Request $request)
    {
        // Cek apakah inputan kosong
        $credentials = $request->validate([
            'nis' => 'required',
            'password' => 'required'
        ]);

        // Proses pencocokan ke database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Jika yang login Admin, lempar ke halaman admin
            if (Auth::user()->role == 'admin') {
                return redirect('/admin/dashboard');
            }
            
            // Jika siswa, lempar ke halaman siswa
            return redirect('/siswa/dashboard');
        }

        // Kalau gagal, kembalikan ke halaman login bawa pesan error
        return back()->with('error', 'NIS atau Password salah!');
    }

    // Menampilkan halaman register
public function showRegister()
{
    return view('register');
}

// Proses simpan data register
public function register(Request $request)
{
    $request->validate([
        'nis' => 'required|unique:users,nis',
        'kelas' => 'required',
        'password' => 'required|min:5|confirmed' // confirmed berarti harus sama dengan password_confirmation
    ]);

    \App\Models\User::create([
        'nis' => $request->nis,
        'kelas' => $request->kelas,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        'role' => 'siswa' // Otomatis jadi siswa kalau daftar sendiri
    ]);

    return redirect('/')->with('success', 'Akun berhasil dibuat! Silakan login.');
}

    // Proses Keluar (Logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}