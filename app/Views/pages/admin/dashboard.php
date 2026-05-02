<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>

<!-- ADMIN BOX -->
<div class="admin-box">
  <i class="fa-solid fa-user-shield"></i>
  <div>
    <h4>SELAMAT DATANG, <?= strtoupper(esc(session()->get('username'))) ?>!</h4>
    <p>Anda masuk sebagai Administrator &nbsp;|&nbsp; Login: <?= date('d M Y, H:i') ?> WIB</p>
  </div>
</div>

<!-- DASHBOARD CARDS -->
<div class="section-title">
  <h3>STATISTIK KONTEN</h3>
  <div class="title-line"></div>
  <div class="title-tag"><i class="fa-solid fa-chart-bar"></i> Overview</div>
</div>

<div class="dash-grid">
  <div class="dash-card">
    <div class="dash-icon yellow"><i class="fa-solid fa-map-location-dot"></i></div>
    <div class="dash-info">
      <div class="num">48</div>
      <div class="label"><i class="fa-solid fa-arrow-up" style="color: #22c55e;"></i> Total Destinasi</div>
    </div>
  </div>
  <div class="dash-card">
    <div class="dash-icon teal"><i class="fa-solid fa-tree"></i></div>
    <div class="dash-info">
      <div class="num">16</div>
      <div class="label"><i class="fa-solid fa-arrow-up" style="color: #22c55e;"></i> Wisata Alam</div>
    </div>
  </div>
  <div class="dash-card">
    <div class="dash-icon orange"><i class="fa-solid fa-bowl-food"></i></div>
    <div class="dash-info">
      <div class="num">120</div>
      <div class="label"><i class="fa-solid fa-arrow-up" style="color: #22c55e;"></i> Menu Kuliner</div>
    </div>
  </div>
  <div class="dash-card">
    <div class="dash-icon pink"><i class="fa-solid fa-users"></i></div>
    <div class="dash-info">
      <div class="num">2.4M</div>
      <div class="label"><i class="fa-solid fa-arrow-up" style="color: #22c55e;"></i> Pengunjung / Tahun</div>
    </div>
  </div>
</div>

<!-- RECENT ACTIVITY -->
<div class="section-title">
  <h3>AKTIVITAS TERKINI</h3>
  <div class="title-line"></div>
</div>

<table class="brutalist-table">
  <thead>
    <tr>
      <th>#</th>
      <th><i class="fa-solid fa-file-lines"></i> Konten</th>
      <th><i class="fa-solid fa-tag"></i> Kategori</th>
      <th><i class="fa-solid fa-calendar"></i> Tanggal Update</th>
      <th><i class="fa-solid fa-circle-dot"></i> Status</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $aktivitas = [
      ['Lawang Sewu','Destinasi Sejarah','12 Jan 2024','Aktif','#22c55e'],
      ['Lumpia Semarang','Kuliner Khas','11 Jan 2024','Aktif','#22c55e'],
      ['Pantai Marina','Wisata Alam','10 Jan 2024','Aktif','#22c55e'],
      ['Kota Lama','Destinasi Budaya','09 Jan 2024','Aktif','#22c55e'],
      ['Wingko Babat','Kuliner Jajan','08 Jan 2024','Draft','#f59e0b'],
      ['Bukit Gombel','Wisata Alam','07 Jan 2024','Aktif','#22c55e'],
    ];
    foreach ($aktivitas as $i => $a):
    ?>
    <tr>
      <td style="font-family: var(--font-mono); font-size: 12px; color: #888;"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></td>
      <td style="font-weight: 700;"><?= $a[0] ?></td>
      <td><span style="background: var(--yellow); border: 2px solid var(--black); font-family: var(--font-mono); font-size: 10px; padding: 2px 8px; font-weight: 700;"><?= $a[1] ?></span></td>
      <td style="font-family: var(--font-mono); font-size: 12px; color: #666;"><?= $a[2] ?></td>
      <td>
        <span style="display: inline-flex; align-items: center; gap: 6px; font-family: var(--font-mono); font-size: 11px; font-weight: 700;">
          <i class="fa-solid fa-circle" style="font-size: 8px; color: <?= $a[4] ?>;"></i>
          <?= $a[3] ?>
        </span>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- QUICK ACTIONS -->
<div class="section-title">
  <h3>AKSI CEPAT</h3>
  <div class="title-line"></div>
</div>

<div style="display: flex; gap: 12px; flex-wrap: wrap;">
  <a href="<?= base_url('/admin/konten') ?>" class="btn-login" style="background: var(--black); color: var(--yellow);">
    <i class="fa-solid fa-plus"></i> Tambah Konten
  </a>
  <a href="<?= base_url('/destinasi') ?>" class="btn-login" style="background: var(--blue); color: var(--white); border-color: var(--blue);">
    <i class="fa-solid fa-eye"></i> Lihat Website
  </a>
  <a href="<?= base_url('/admin/pengaturan') ?>" class="btn-login" style="background: var(--teal); color: var(--black); border-color: var(--teal);">
    <i class="fa-solid fa-sliders"></i> Pengaturan
  </a>
</div>

<?= $this->endSection() ?>
