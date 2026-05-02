<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * PengaturanController — Pengaturan Website
 * SOAL 04: Hanya untuk Admin (dilindungi filter 'auth')
 */
class PengaturanController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Pengaturan — Explore Semarang',
            'breadcrumb' => 'Admin / Pengaturan',
        ];
        return view('pages/admin/pengaturan', $data);
    }

    public function update(): \CodeIgniter\HTTP\RedirectResponse
    {
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
