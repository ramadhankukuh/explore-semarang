<?php

namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * AuthController
 *
 * SOAL 04: Autentikasi menggunakan data STATIS (tanpa database).
 * Username dan password (hash) dibaca langsung dari array PHP.
 *
 * Admin : username = 'kuh', password = 'admin123'
 *
 * Akses:
 * - GET  /login  → Tampilkan form login
 * - POST /login  → Proses autentikasi
 * - GET  /logout → Hapus session, redirect ke home
 */
class AuthController extends BaseController
{
    // ============================================================
    // SOAL 04: Data statis pengguna (dibaca dari file PHP)
    // Password sudah di-hash menggunakan password_hash()
    // Tidak menggunakan database sama sekali
    // ============================================================
    private array $staticUsers = [
        [
            'username' => 'kuh',
            'password' => '$2y$10$BMzb/PGAzDqfjkiZsSP3..0AG233ZDMfFRIpP4YB49LNp.gUTlTTK',
            'role'     => 'admin',
            'name'     => 'Administrator',
        ],
    ];

    /**
     * GET /login
     * Tampilkan halaman login.
     * Jika sudah login, langsung redirect ke dashboard.
     */
    public function index(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        // Jika sudah login, redirect ke dashboard admin
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/admin/dashboard'));
        }

        $data = [
            'title'      => 'Login - Explore Semarang',
            'breadcrumb' => 'Login Admin',
        ];

        return view('pages/login', $data);
    }

    /**
     * POST /login
     * Proses autentikasi: cocokkan username & password dengan data statis.
     * Password diverifikasi menggunakan password_verify()
     */
    public function authenticate(): \CodeIgniter\HTTP\RedirectResponse
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Cari user di array statis
        $foundUser = null;
        foreach ($this->staticUsers as $user) {
            if ($user['username'] === $username && password_verify($password, $user['password'])) {
                $foundUser = $user;
                break;
            }
        }

        if ($foundUser !== null) {
            // Login berhasil — set session
            session()->set([
                'isLoggedIn' => true,
                'username'   => $foundUser['username'],
                'name'       => $foundUser['name'],
                'role'       => $foundUser['role'],
            ]);

            return redirect()
                ->to(base_url('/admin/dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $foundUser['name'] . '!');
        }

        // Login gagal — kembali ke form dengan pesan error
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Username atau password salah. Silakan coba lagi.');
    }

    /**
     * GET /logout
     * Hapus session dan redirect ke beranda.
     */
    public function logout(): \CodeIgniter\HTTP\RedirectResponse
    {
        session()->destroy();

        return redirect()
            ->to(base_url('/'))
            ->with('success', 'Anda telah berhasil logout.');
    }
}