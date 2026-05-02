<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>

<!-- PAGE HEADER -->
<div class="page-header" style="background: #450a0a;">
  <div>
    <h2 style="color: var(--orange);">KULINER KHAS</h2>
    <p style="color: #fca5a5;"><i class="fa-solid fa-bowl-food"></i> &nbsp;Cita rasa autentik Semarang yang menggugah selera</p>
  </div>
  <div class="page-header-icon" style="color: rgba(255,77,0,0.15);"><i class="fa-solid fa-utensils"></i></div>
</div>

<!-- TOP PICKS BANNER -->
<div style="border: var(--border); background: var(--orange); padding: 16px 24px; margin-bottom: 28px; box-shadow: var(--shadow); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
  <div style="display: flex; align-items: center; gap: 12px; color: var(--white);">
    <i class="fa-solid fa-fire" style="font-size: 24px;"></i>
    <div>
      <strong style="font-family: var(--font-display); font-size: 20px; letter-spacing: 1px;">TOP KULINER PICKS 2026</strong>
      <p style="font-family: var(--font-mono); font-size: 11px; margin-top: 2px; opacity: 0.8;">Dipilih berdasarkan rating dan ulasan wisatawan</p>
    </div>
  </div>
  <div style="font-family: var(--font-mono); font-size: 24px; color: var(--white); font-weight: 700;">24 Menu</div>
</div>

<!-- KULINER MAKANAN BERAT -->
<div class="section-title">
  <h3>MAKANAN KHAS</h3>
  <div class="title-line"></div>
  <div class="title-tag" style="background: var(--orange);"><i class="fa-solid fa-bowl-food"></i> Makanan</div>
</div>

<?php
$makanan = [
  [
    'nama'=>'Lumpia Semarang',
    'desc'=>'Makanan khas Semarang paling ikonik. Kulit lumpia tipis renyah berisi rebung, udang, dan telur. Ada versi basah dan goreng.',
    'tempat'=>'Gang Lombok, Jl. Pemuda',
    'harga'=>'Rp 7.000–12.000',
    'rating'=>'5.0',
    'cat'=>'Wajib Coba',
    'img'=> base_url('assets/images/kuliner/lumpia.png')
  ],
  [
    'nama'=>'Bandeng Presto',
    'desc'=>'Ikan bandeng dimasak dengan teknik presto hingga duri-durinya lunak. Bumbu rempah meresap sempurna, gurih dan lezat.',
    'tempat'=>'Jl. Pandanaran (Oleh-Oleh)',
    'harga'=>'Rp 35.000–80.000',
    'rating'=>'4.8',
    'cat'=>'Oleh-Oleh',
    'img'=> base_url('assets/images/kuliner/bandeng-presto.png')
  ],
  [
    'nama'=>'Tahu Gimbal',
    'desc'=>'Tahu goreng, gimbal udang, dan lontong disiram bumbu kacang petis yang khas. Street food Semarang yang autentik.',
    'tempat'=>'Simpang Lima, Lapangan Gasibu',
    'harga'=>'Rp 15.000–25.000',
    'rating'=>'4.7',
    'cat'=>'Street Food',
    'img'=> base_url('assets/images/kuliner/tahu-gimbal.png')
  ],
  [
    'nama'=>'Soto Semarang',
    'desc'=>'Soto bening dengan kuah kaldu ayam bening yang segar. Disajikan dengan suwiran ayam, taoge, dan perasan jeruk nipis.',
    'tempat'=>'Berbagai warung kota',
    'harga'=>'Rp 15.000–30.000',
    'rating'=>'4.6',
    'cat'=>'Makanan Khas',
    'img'=> base_url('assets/images/kuliner/soto.png')
  ],
  [
    'nama'=>'Mie Kopyok',
    'desc'=>'Mie khas Semarang dengan kuah kaldu sapi bening, tahu pong, dan ditaburi bawang goreng. Sederhana namun kaya rasa.',
    'tempat'=>'Jl. Tanjung, Jl. Kartini',
    'harga'=>'Rp 15.000–25.000',
    'rating'=>'4.5',
    'cat'=>'Makanan Khas',
    'img'=> base_url('assets/images/kuliner/mie-kopyok.png')
  ],
];
?>

<div class="food-grid">
  <?php foreach ($makanan as $m): ?>
  <div class="food-card">
    <div class="food-card-img-placeholder" style="background: linear-gradient(135deg, #1c0605 0%, #450a0a 100%); position: relative; overflow: hidden;">
      <img src="<?= $m['img'] ?>" 
           alt="<?= $m['nama'] ?>"
           style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
    </div>
    <div class="food-card-body">
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
        <div class="card-tag orange" style="font-size: 9px;"><?= $m['cat'] ?></div>
        <div style="font-family: var(--font-mono); font-size: 11px; color: var(--orange);">
          <i class="fa-solid fa-star" style="color: var(--yellow);"></i> <?= $m['rating'] ?>
        </div>
      </div>
      <div class="food-card-name"><?= $m['nama'] ?></div>
      <p style="font-size: 12px; color: #666; line-height: 1.6; margin-bottom: 10px;"><?= $m['desc'] ?></p>
      <p style="font-family: var(--font-mono); font-size: 11px; color: #888;">
        <i class="fa-solid fa-location-dot" style="color: var(--orange);"></i> <?= $m['tempat'] ?>
      </p>
      <div class="food-card-price">
        <span class="price-tag"><i class="fa-solid fa-tag"></i> <?= $m['harga'] ?></span>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- JAJAN / OLEH-OLEH -->
<div class="section-title">
  <h3>JAJAN & OLEH-OLEH</h3>
  <div class="title-line"></div>
  <div class="title-tag" style="background: var(--pink);"><i class="fa-solid fa-gift"></i> Oleh-Oleh</div>
</div>

<?php
$jajan = [
  [
    'nama'=>'Wingko Babat',
    'harga'=>'Rp 3.000/biji',
    'tempat'=>'Stasiun Tawang',
    'rating'=>'4.9',
    'img'=> base_url('assets/images/kuliner/wingko-babat.png')
  ],
  [
    'nama'=>'Kue Sarang Madu',
    'harga'=>'Rp 5.000/biji',
    'tempat'=>'Toko Kue Kota Lama',
    'rating'=>'4.6',
    'img'=> base_url('assets/images/kuliner/kue-sarang-madu.jpeg')
  ],
  [
    'nama'=>'Sambal Lingkung',
    'harga'=>'Rp 30.000/botol',
    'tempat'=>'Pasar Johar',
    'rating'=>'4.7',
    'img'=> base_url('assets/images/kuliner/sambal-lingkung.png')
  ],
];
?>

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 40px;">
  <?php foreach ($jajan as $j): ?>
  <div style="border: var(--border); padding: 0; background: var(--white); box-shadow: var(--shadow); text-align: center; transition: all 0.15s; cursor: pointer; overflow: hidden;" onmouseover="this.style.transform='translate(-3px,-3px)'; this.style.boxShadow='8px 8px 0 var(--black)'" onmouseout="this.style.transform=''; this.style.boxShadow='var(--shadow)'">
    <div style="height: 120px; position: relative; overflow: hidden;">
      <img src="<?= $j['img'] ?>" 
           alt="<?= $j['nama'] ?>"
           style="width:100%; height:100%; object-fit:cover;">
    </div>
    <div style="padding: 16px;">
      <div style="font-family: var(--font-display); font-size: 18px; margin-bottom: 4px;"><?= $j['nama'] ?></div>
      <div style="font-family: var(--font-mono); font-size: 10px; color: #888; margin-bottom: 8px;">
        <i class="fa-solid fa-location-dot" style="color: var(--orange);"></i> <?= $j['tempat'] ?>
      </div>
      <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 8px;">
        <div style="font-family: var(--font-mono); font-size: 11px; color: var(--orange);">
          <i class="fa-solid fa-star" style="color: var(--yellow);"></i> <?= $j['rating'] ?>
        </div>
        <div style="background: var(--yellow); border: 2px solid var(--black); font-family: var(--font-mono); font-size: 11px; font-weight: 700; padding: 4px 8px;">
          <?= $j['harga'] ?>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?= $this->endSection() ?>