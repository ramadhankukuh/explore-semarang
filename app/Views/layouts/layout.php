<?php
/**
 * layout.php — Layout utama untuk halaman yang membutuhkan login
 * Explore Semarang | CodeIgniter 4
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $title ?? 'Explore Semarang' ?></title>

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Bebas+Neue&family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Main CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
</head>
<body>

<div class="wrapper">

  <!-- ========== SIDEBAR ========== -->
  <?= $this->include('components/sidebar') ?>

  <!-- Sidebar overlay (mobile) -->
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

  <!-- ========== MAIN CONTENT ========== -->
  <div class="main-content">

    <!-- TOPBAR / HEADER -->
    <?= $this->include('components/header') ?>

    <!-- PAGE BODY -->
    <main class="page-body">
      <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER -->
    <?= $this->include('components/footer') ?>

  </div><!-- /.main-content -->
</div><!-- /.wrapper -->

<!-- JS -->
<script>
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  sidebar.classList.toggle('open');
  overlay.classList.toggle('active');
}
</script>

</body>
</html>
