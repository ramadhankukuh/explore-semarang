<?php

namespace Config;

use App\Filters\AuthFilter;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

/**
 * Filters.php — Konfigurasi Filter CodeIgniter 4
 *
 * SOAL 02: Mendaftarkan AuthFilter dengan alias 'auth'
 * yang digunakan di Routes.php untuk melindungi halaman admin.
 *
 * @package Config
 */
class Filters extends BaseConfig
{
    /**
     * Mendaftarkan filter dengan nama alias.
     * 'auth' => AuthFilter akan digunakan di group route /admin
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,

        // === SOAL 02: AuthFilter ===
        // Alias 'auth' digunakan di Routes.php
        'auth' => AuthFilter::class,
    ];

    /**
     * Filter yang berjalan untuk SEMUA request (global).
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            'csrf' => ['except' => ['api/*']],
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * Filter berdasarkan HTTP method.
     */
    public array $methods = [];

    /**
     * Filter berdasarkan pola URI.
     * Alternatif mendaftarkan filter selain di Routes.php.
     *
     * Contoh:
     * 'before' => [
     *     'admin/*' => ['auth'],
     * ]
     */
    public array $filters = [];
}
