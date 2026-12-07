<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Login & logout manual (tanpa Breeze / UI / Jetstream / Fortify).
 * Autentikasi memakai Session Laravel + pengecekan password dengan Hash::check().
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        // Kalau sudah login, tidak perlu melihat form login lagi
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Ganti ID session (mencegah session fixation), lalu simpan data admin di session
        $request->session()->regenerate();
        $request->session()->put([
            'admin_id'   => $user->id,
            'admin_nama' => $user->name,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Selamat datang, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_nama']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
