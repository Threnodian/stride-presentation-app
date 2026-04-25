<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLogin()
    {
        return view('auth.login'); // Kita buat view-nya nanti
    }

    // Proses form login (Tembak API Vercel)
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Tembak API Vercel
        $response = Http::post('https://jwt-auth-eight-neon.vercel.app/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            // Ambil token dari respon API
            $token = $response->json('refreshToken');

            // Simpan token ke session (ini tiket masuknya)
            Session::put('api_token', $token);
            // Kita simpan juga emailnya buat dipakai nanti
            Session::put('user_email', $request->email);

            return redirect()->route('master.index')->with('success', 'Berhasil Login!');
        }

        // Jika gagal login (misal password salah)
        return back()->with('error', 'Login gagal. Periksa email atau password Anda.');
    }

    // Proses logout
    public function logout()
    {
        $token = Session::get('api_token');

        if ($token) {
             // Tembak API Logout Vercel
             Http::withToken($token)->get('https://jwt-auth-eight-neon.vercel.app/logout');
             // Hapus tiket masuk dari session
             Session::flush();
        }

        return redirect('/')->with('success', 'Berhasil Logout.');
    }
}