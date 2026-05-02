<?php
namespace App\Controllers;

/**
 * AlamController — Halaman Wisata Alam
 * SOAL 04: Guest accessible
 */
class AlamController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Wisata Alam - Explore Semarang',
            'breadcrumb' => 'Wisata Alam',
        ];
        return view('pages/alam', $data);
    }
}
