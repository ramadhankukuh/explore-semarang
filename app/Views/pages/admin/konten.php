<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h2>KELOLA KONTEN</h2>
    <p><i class="fa-solid fa-newspaper"></i> &nbsp;Manajemen konten website Explore Semarang</p>
  </div>
  <div class="page-header-icon"><i class="fa-solid fa-newspaper"></i></div>
</div>

<div class="alert alert-info">
  <i class="fa-solid fa-circle-info"></i>
  <span>Halaman ini hanya dapat diakses oleh Administrator yang sudah login.</span>
</div>

<!-- TAMBAH KONTEN FORM -->
<div style="border: var(--border); padding: 28px; background: var(--white); box-shadow: var(--shadow); margin-bottom: 32px;">
  <div style="font-family: var(--font-display); font-size: 28px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 3px solid var(--black);">
    <i class="fa-solid fa-plus-circle" style="color: var(--teal);"></i> TAMBAH KONTEN BARU
  </div>
  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
    <div class="form-group" style="margin: 0;">
      <label style="font-family: var(--font-mono); font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px; font-weight: 700;">Judul Konten</label>
      <input type="text" placeholder="Masukkan judul..." style="width: 100%; padding: 12px; border: 2px solid #333; font-family: var(--font-body); font-size: 14px; outline: none; background: var(--white);">
    </div>
    <div class="form-group" style="margin: 0;">
      <label style="font-family: var(--font-mono); font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px; font-weight: 700;">Kategori</label>
      <select style="width: 100%; padding: 12px; border: 2px solid #333; font-family: var(--font-body); font-size: 14px; background: var(--white); outline: none; cursor: pointer;">
        <option>Destinasi Sejarah</option>
        <option>Wisata Alam</option>
        <option>Kuliner Khas</option>
        <option>Budaya & Tradisi</option>
      </select>
    </div>
  </div>
  <div style="margin-top: 16px;">
    <label style="font-family: var(--font-mono); font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px; font-weight: 700;">Deskripsi</label>
    <textarea rows="4" placeholder="Tulis deskripsi konten..." style="width: 100%; padding: 12px; border: 2px solid #333; font-family: var(--font-body); font-size: 14px; outline: none; resize: vertical; background: var(--white);"></textarea>
  </div>
  <button class="btn-login" style="margin-top: 16px; background: var(--teal); border-color: var(--teal); color: var(--black);">
    <i class="fa-solid fa-floppy-disk"></i> Simpan Konten
  </button>
</div>

<!-- DAFTAR KONTEN -->
<div class="section-title">
  <h3>DAFTAR KONTEN</h3>
  <div class="title-line"></div>
</div>

<table class="brutalist-table">
  <thead>
    <tr>
      <th>#</th>
      <th>Judul</th>
      <th>Kategori</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $konten = [
      ['Lawang Sewu','Destinasi Sejarah','Aktif'],
      ['Pantai Marina','Wisata Alam','Aktif'],
      ['Lumpia Semarang','Kuliner Khas','Aktif'],
      ['Kota Lama','Budaya & Tradisi','Aktif'],
      ['Bandeng Presto','Kuliner Khas','Draft'],
    ];
    foreach ($konten as $i => $k):
    ?>
    <tr>
      <td style="font-family: var(--font-mono); font-size: 12px; color: #888;"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></td>
      <td style="font-weight: 700;"><?= $k[0] ?></td>
      <td><span style="background: var(--yellow); border: 2px solid var(--black); font-family: var(--font-mono); font-size: 10px; padding: 2px 8px; font-weight: 700;"><?= $k[1] ?></span></td>
      <td>
        <span style="font-family: var(--font-mono); font-size: 11px; font-weight: 700; color: <?= $k[2]==='Aktif' ? '#22c55e' : '#f59e0b' ?>;">
          <i class="fa-solid fa-circle" style="font-size: 8px;"></i> <?= $k[2] ?>
        </span>
      </td>
      <td style="display: flex; gap: 6px;">
        <button style="background: var(--blue); color: white; border: 2px solid var(--black); padding: 4px 10px; font-family: var(--font-mono); font-size: 10px; cursor: pointer; font-weight: 700;">
          <i class="fa-solid fa-pen"></i> Edit
        </button>
        <button style="background: var(--orange); color: white; border: 2px solid var(--black); padding: 4px 10px; font-family: var(--font-mono); font-size: 10px; cursor: pointer; font-weight: 700;">
          <i class="fa-solid fa-trash"></i>
        </button>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?= $this->endSection() ?>
