<?php
namespace App\Controllers;

/**
 * DestinasiController — Halaman Destinasi Wisata
 * SOAL 04: Guest accessible
 */
class DestinasiController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Destinasi - Explore Semarang',
            'breadcrumb' => 'Destinasi Wisata',
        ];
        return view('pages/destinasi', $data);
    }
}
