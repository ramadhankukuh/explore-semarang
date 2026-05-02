<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AuthFilter
 *
 * Filter untuk melindungi halaman yang membutuhkan login.
 * Jika user belum login, redirect ke halaman login.
 *
 * Terapkan di Routes.php atau app/Config/Filters.php
 *
 * @package App\Filters
 */
class AuthFilter implements FilterInterface
{
    /**
     * Dijalankan SEBELUM controller.
     * Cek apakah user sudah login via session.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika belum login, redirect ke halaman login
        if (! session()->get('isLoggedIn')) {
            return redirect()
                ->to(base_url('/login'))
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        }
    }

    /**
     * Dijalankan SETELAH controller.
     * Tidak ada aksi yang diperlukan di sini.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do
    }
}
