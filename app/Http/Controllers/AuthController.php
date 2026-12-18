<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Controller autentikasi.
 *
 * Mengurus tiga hal: daftar akun, masuk, dan keluar.
 * Password tidak pernah disimpan sebagai teks biasa karena model User
 * memakai cast "hashed" dari Laravel.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan form masuk sesuai desain "Join Us" di Figma.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Memeriksa email dan password, lalu membuat sesi login.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validasi dulu agar data kosong/format salah tidak masuk proses login.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Auth::attempt mencocokkan email dan password dengan data di database.
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak cocok.'])
                ->onlyInput('email');
        }

        // Ganti ID sesi setelah login untuk mencegah session fixation.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Menampilkan form daftar sesuai desain "Join Us" di Figma.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Membuat akun baru, lalu langsung masuk ke dashboard.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
    'name' => ['required', 'string', 'max:100'],
    'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
    'password' => ['required', Password::min(8)],
], [
    'name.required' => 'Nama wajib diisi.',
    'email.required' => 'Email wajib diisi.',
    'email.email' => 'Format email belum benar.',
    'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
    'password.required' => 'Password wajib diisi.',
    'password.min' => 'Password minimal 8 karakter.',
]);

        $user = User::create([
    'nama' => $validated['name'],
    'email' => $validated['email'],
    'jenis_akun' => 'pemula',
    'kata_sandi' => $validated['password'],
]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang di Mrintis!');
    }

    /**
     * Menghapus sesi login dan kembali ke landing page.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalidate menghapus data sesi lama; token CSRF dibuat ulang.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
