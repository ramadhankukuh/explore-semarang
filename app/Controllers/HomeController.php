<?php
// ============================
// HomeController.php
// ============================
namespace App\Controllers;

/**
 * HomeController — Halaman Utama
 * SOAL 04: Dapat diakses oleh Guest (tanpa login)
 */
class HomeController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Home - Explore Semarang',
            'breadcrumb' => 'Home',
        ];
        return view('pages/home', $data);
    }
}
