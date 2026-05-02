<?php
/**
 * components/header.php
 * Topbar — Explore Semarang
 */
?>

<header class="topbar">
  <div class="topbar-left">
    <!-- Hamburger (mobile) -->
    <button class="hamburger" onclick="toggleSidebar()">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
      <i class="fa-solid fa-location-dot" style="color: var(--orange);"></i>
      &nbsp;<?= $breadcrumb ?? 'Home' ?>
    </div>
  </div>

  <div class="topbar-right">
    <?php if (session()->get('isLoggedIn')): ?>
      <!-- User info badge -->
      <div class="user-badge">
        <i class="fa-solid fa-user-shield"></i>
        <?= esc(session()->get('username')) ?>
        &nbsp;<span style="color: var(--orange); font-size: 9px;">[ADMIN]</span>
      </div>
      <!-- Logout button -->
      <a href="<?= base_url('/logout') ?>" class="btn-logout">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    <?php else: ?>
      <!-- Login button -->
      <a href="<?= base_url('/login') ?>" class="btn-login">
        <i class="fa-solid fa-right-to-bracket"></i> Login Admin
      </a>
    <?php endif; ?>
  </div>
</header>
