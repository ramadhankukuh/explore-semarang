<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * DashboardController — Halaman Dashboard Admin
 * SOAL 04: Hanya untuk Admin (dilindungi filter 'auth')
 */
class DashboardController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Dashboard Admin - Explore Semarang',
            'breadcrumb' => 'Admin / Dashboard',
        ];
        return view('pages/admin/dashboard', $data);
    }
}
