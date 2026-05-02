<?php
/**
 * components/sidebar.php
 * Sidebar navigasi utama — Explore Semarang
 */

// Gunakan service('request')->getUri() BUKAN ->uri
use CodeIgniter\HTTP\URI;

$currentUri = service('request')->getUri()->getPath();

function isActive(string $path, string $current): string {
    // Bersihkan path dari trailing slash
    $current = rtrim($current, '/');
    $path = ltrim($path, '/');
    
    if ($current === $path) {
        return 'active';
    }
    
    // Cek jika current path dimulai dengan path (untuk nested routes)
    if (str_starts_with($current, $path) && $path !== '') {
        return 'active';
    }
    
    return '';
}
?>

<aside class="sidebar" id="sidebar">

  <!-- BRAND -->
  <div class="sidebar-brand">
    <div class="logo-tag"><i class="fa-solid fa-location-dot"></i> Jawa Tengah</div>
    <h1>EXPLORE<br><span>SEMARANG</span></h1>
    <p>Kota Atlas & Kuliner</p>
  </div>

  <!-- NAVIGATION -->
  <nav class="sidebar-nav">

    <!-- GUEST MENU -->
    <div class="nav-section">Jelajahi</div>
    <ul>
      <li>
        <a href="<?= base_url('/') ?>" class="<?= isActive('/', $currentUri) ?>">
          <i class="fa-solid fa-house"></i> Home
        </a>
      </li>
      <li>
        <a href="<?= base_url('/destinasi') ?>" class="<?= isActive('destinasi', $currentUri) ?>">
          <i class="fa-solid fa-map-location-dot"></i> Destinasi
        </a>
      </li>
      <li>
        <a href="<?= base_url('/alam') ?>" class="<?= isActive('alam', $currentUri) ?>">
          <i class="fa-solid fa-tree"></i> Alam
        </a>
      </li>
      <li>
        <a href="<?= base_url('/kuliner') ?>" class="<?= isActive('kuliner', $currentUri) ?>">
          <i class="fa-solid fa-bowl-food"></i> Kuliner
        </a>
      </li>
    </ul>

    <?php if (session()->get('isLoggedIn')): ?>
    <!-- ADMIN MENU -->
    <div class="nav-section">Admin Panel</div>
    <ul>
      <li>
        <a href="<?= base_url('/admin/dashboard') ?>" class="<?= isActive('admin/dashboard', $currentUri) ?>">
          <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
      </li>
      <li>
        <a href="<?= base_url('/admin/konten') ?>" class="<?= isActive('admin/konten', $currentUri) ?>">
          <i class="fa-solid fa-newspaper"></i> Kelola Konten
        </a>
      </li>
      <li>
        <a href="<?= base_url('/admin/pengaturan') ?>" class="<?= isActive('admin/pengaturan', $currentUri) ?>">
          <i class="fa-solid fa-sliders"></i> Pengaturan
        </a>
      </li>
    </ul>
    <?php endif; ?>

  </nav>

  <!-- FOOTER SIDEBAR -->
  <div class="sidebar-footer">
    <i class="fa-solid fa-circle" style="color: #22c55e; font-size: 8px;"></i>
    &nbsp;Versi 1.0 &middot; CI4
    <br>
    <span style="color: #333;">&copy; 2024 Explore Semarang</span>
  </div>

</aside>