<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * KontenController — Kelola Konten Website
 * SOAL 04: Hanya untuk Admin (dilindungi filter 'auth')
 */
class KontenController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Kelola Konten - Explore Semarang',
            'breadcrumb' => 'Admin / Kelola Konten',
        ];
        return view('pages/admin/konten', $data);
    }

    public function store(): \CodeIgniter\HTTP\RedirectResponse
    {
        // Simpan konten (implementasi sesuai kebutuhan)
        return redirect()->back()->with('success', 'Konten berhasil disimpan!');
    }
}
