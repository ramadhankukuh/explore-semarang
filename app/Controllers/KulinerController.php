<?php
namespace App\Controllers;

/**
 * KulinerController — Halaman Kuliner Khas
 * SOAL 04: Guest accessible
 */
class KulinerController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Kuliner Khas - Explore Semarang',
            'breadcrumb' => 'Kuliner Khas Semarang',
        ];
        return view('pages/kuliner', $data);
    }
}
