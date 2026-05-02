<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>

<!-- PAGE HEADER -->
<div class="page-header" style="background: #0a3622;">
  <div>
    <h2 style="color: var(--teal);">WISATA ALAM</h2>
    <p style="color: #6ee7b7;"><i class="fa-solid fa-tree"></i> &nbsp;Keindahan alam yang tersembunyi di Semarang</p>
  </div>
  <div class="page-header-icon" style="color: rgba(0,201,167,0.2);"><i class="fa-solid fa-leaf"></i></div>
</div>

<!-- INFO STRIP -->
<div style="border: var(--border); background: var(--teal); padding: 16px 24px; margin-bottom: 28px; box-shadow: var(--shadow); display: flex; align-items: center; gap: 16px;">
  <i class="fa-solid fa-circle-info" style="font-size: 24px; color: var(--black);"></i>
  <div>
    <strong style="font-family: var(--font-mono); font-size: 13px;">TIP WISATAWAN</strong>
    <p style="font-family: var(--font-mono); font-size: 11px; color: #1a1a1a; margin-top: 2px;">Waktu terbaik mengunjungi wisata alam Semarang adalah pagi hari pukul 07.00–10.00 untuk menghindari panas terik.</p>
  </div>
</div>

<!-- ALAM GRID -->
<?php
$alam = [
  [
    'nama'=>'Pantai Marina',
    'lokasi'=>'Tawangsari, Semarang Barat',
    'desc'=>'Pantai buatan yang indah dengan fasilitas lengkap, jogging track tepi pantai, dan pemandangan sunset yang cantik. Cocok untuk keluarga.',
    'fasilitas'=>['Parkir Luas','Gazebo','Wahana Air','Kuliner'],
    'jam'=>'06.00 – 18.00',
    'harga'=>'Rp 8.000',
    'color'=>'#0891b2',
    'img'=> base_url("assets/images/alam/pantai-marina.png")
  ],
  [
    'nama'=>'Bukit Gombel',
    'lokasi'=>'Gombel, Gunungpati',
    'desc'=>'Perbukitan di atas kota Semarang yang menawarkan panorama kota yang memukau, terutama di malam hari. Spot favorit foto malam.',
    'fasilitas'=>['Warung Kopi','Gardu Pandang','Area Foto','Parkir'],
    'jam'=>'00.00 – 24.00',
    'harga'=>'Gratis',
    'color'=>'#065f46',
    'img'=> base_url("assets/images/alam/bukit-gombel.png")
  ],
  [
    'nama'=>'Goa Kreo',
    'lokasi'=>'Kandri, Gunungpati',
    'desc'=>'Goa bersejarah yang dikelilingi hutan lindung. Terdapat koloni kera ekor panjang yang jinak dan aliran sungai yang jernih.',
    'fasilitas'=>['Pemandu Wisata','Warung','Toilet','Jembatan Gantung'],
    'jam'=>'07.00 – 17.00',
    'harga'=>'Rp 5.000',
    'color'=>'#78350f',
    'img'=> base_url("assets/images/alam/goa-kreo.png")
  ],
  [
    'nama'=>'Pantai Maron',
    'lokasi'=>'Tambak Harjo, Semarang Barat',
    'desc'=>'Pantai alami yang masih asri dengan pohon cemara pantai yang rindang. Suasana tenang dan cocok untuk melepas penat.',
    'fasilitas'=>['Warung Ikan','Area Piknik','Parkir'],
    'jam'=>'06.00 – 18.00',
    'harga'=>'Rp 5.000',
    'color'=>'#0c4a6e',
    'img'=> base_url("assets/images/alam/pantai-maron.png")
  ],
  [
    'nama'=>'Kandri Eco Park',
    'lokasi'=>'Kandri, Gunungpati',
    'desc'=>'Ekowisata dengan berbagai tanaman langka, kolam ikan, dan area outbound. Ramah anak dan keluarga.',
    'fasilitas'=>['Outbound','Kolam Renang','Resto','Camping'],
    'jam'=>'08.00 – 17.00',
    'harga'=>'Rp 15.000',
    'color'=>'#14532d',
    'img'=> base_url("assets/images/alam/eco-park.png")
  ],
  [
    'nama'=>'Kebun Binatang Mangkang',
    'lokasi'=>'Mangkang, Semarang Barat',
    'desc'=>'Kebun binatang terbesar di Jawa Tengah dengan koleksi satwa dari berbagai penjuru dunia dan fasilitas yang lengkap.',
    'fasilitas'=>['Area Satwa','Perahu','Wahana Anak','Food Court'],
    'jam'=>'08.00 – 17.00',
    'harga'=>'Rp 20.000',
    'color'=>'#365314',
    'img'=> base_url("assets/images/alam/semarang-zoo.png")
  ],
];
?>

<div class="cards-grid">
  <?php foreach ($alam as $a): ?>
  <div class="card">
    <div class="card-img-placeholder" style="background: linear-gradient(135deg, <?= $a['color'] ?>aa 0%, <?= $a['color'] ?>44 100%); border-bottom: var(--border); position: relative; overflow: hidden;">
      <img src="<?= $a['img'] ?>" 
           alt="<?= $a['nama'] ?>"
           style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
    </div>
    <div class="card-body">
      <div class="card-tag" style="background: var(--teal);"><i class="fa-solid fa-tree"></i> Wisata Alam</div>
      <div class="card-title"><?= $a['nama'] ?></div>
      <p style="font-family: var(--font-mono); font-size: 11px; color: var(--orange); margin-bottom: 8px;">
        <i class="fa-solid fa-location-dot"></i> <?= $a['lokasi'] ?>
      </p>
      <p class="card-desc"><?= $a['desc'] ?></p>
      <!-- Fasilitas pills -->
      <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px;">
        <?php foreach ($a['fasilitas'] as $f): ?>
          <span style="background: #f0f0e8; border: 2px solid #333; font-family: var(--font-mono); font-size: 9px; padding: 2px 8px; font-weight: 700; text-transform: uppercase;">
            <?= $f ?>
          </span>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card-footer">
      <span><i class="fa-solid fa-clock"></i> <?= $a['jam'] ?></span>
      <span style="background: var(--yellow); color: var(--black); padding: 2px 8px; border: 2px solid var(--black); font-weight: 700;"><?= $a['harga'] ?></span>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?= $this->endSection() ?>