<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>

<!-- ===== HERO ===== -->
<div class="hero">
  <div class="hero-badge"><i class="fa-solid fa-star"></i> &nbsp;#1 Destinasi Jawa Tengah</div>
  <h2>KOTA <span>ATLAS</span></h2>
  <p>Semarang — kota di bibir laut Jawa yang kaya warisan budaya, kuliner khas, dan keindahan alam yang menawan. Dari Lawang Sewu hingga Pantai Marina.</p>
  <div class="hero-actions">
    <a href="<?= base_url('/destinasi') ?>" class="btn-primary">
      <i class="fa-solid fa-map-location-dot"></i> Jelajahi Destinasi
    </a>
    <a href="<?= base_url('/kuliner') ?>" class="btn-outline">
      <i class="fa-solid fa-bowl-food"></i> Kuliner Khas
    </a>
  </div>
</div>

<!-- ===== MARQUEE ===== -->

<div style="display: grid; grid-template-columns: repeat(1, 1fr);">
<div class="marquee-strip">
  <div class="marquee-inner">
    <?php foreach (array_fill(0, 2, null) as $_): ?>
      <span>Lawang Sewu</span>
      <span>Kota Lama</span>
      <span>Pantai Marina</span>
      <span>Sam Poo Kong</span>
      <span>Tugu Muda</span>
      <span>Simpang Lima</span>
      <span>Lumpia</span>
      <span>Wingko Babat</span>
      <span>Bandeng Presto</span>
    <?php endforeach; ?>
  </div>
</div>
</div>

<!-- ===== STAT STRIP ===== -->
<div class="stat-strip">
  <div class="stat-item">
    <div class="stat-num">48+</div>
    <div class="stat-label"><i class="fa-solid fa-map-pin"></i> Destinasi</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">120+</div>
    <div class="stat-label"><i class="fa-solid fa-utensils"></i> Kuliner</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">16</div>
    <div class="stat-label"><i class="fa-solid fa-tree"></i> Wisata Alam</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">2M+</div>
    <div class="stat-label"><i class="fa-solid fa-users"></i> Wisatawan</div>
  </div>
</div>

<!-- ===== FEATURED DESTINASI ===== -->
<div class="section-title">
  <h3>DESTINASI UNGGULAN</h3>
  <div class="title-line"></div>
  <div class="title-tag"><i class="fa-solid fa-fire"></i> Hot</div>
</div>

<div class="featured-row">
  <div class="card-featured">
<div class="featured-img-placeholder" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); overflow: hidden; position: relative;">
  <img src="<?= base_url('assets/images/lawang-sewu.png') ?>" 
       alt="Lawang Sewu"
       style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
  <!-- <span style="position:relative; z-index:1; font-size: 80px; display: flex; align-items: center; justify-content: center; height: 100%;">🏛️</span> -->
</div>
    <div class="featured-body">
      <div>
        <div class="featured-label"><i class="fa-solid fa-crown"></i> &nbsp;#1 Ikon Semarang</div>
        <div class="featured-title">LAWANG<br>SEWU</div>
        <p class="featured-desc">Gedung bersejarah peninggalan Belanda yang ikonik, dikenal dengan seribu pintunya dan kisah-kisah misterinya yang mengundang penasaran.</p>
      </div>
      <a href="<?= base_url('/destinasi') ?>" class="btn-primary" style="width: fit-content; margin-top: 20px; display: inline-block;">
        Lihat Detail <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>
</div>

<!-- ===== KATEGORI CARDS ===== -->
<div class="section-title">
  <h3>KATEGORI WISATA</h3>
  <div class="title-line"></div>
</div>

<div class="cards-grid">
  <a href="<?= base_url('/destinasi') ?>" class="card">
    <div class="card-img-placeholder" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); position: relative; overflow: hidden;">
      <img src="<?= base_url('assets/images/wisata-budaya.png') ?>" 
           alt="Wisata Budaya"
           style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
      <!-- <span style="position:relative; z-index:1; font-size: 60px; display: flex; align-items: center; justify-content: center; height: 100%; background: rgba(0,0,0,0.3); width: 100%;"></span> -->
    </div>
    <div class="card-body">
      <div class="card-tag blue"><i class="fa-solid fa-city"></i> Budaya</div>
      <div class="card-title">Wisata Budaya</div>
      <p class="card-desc">Jelajahi warisan budaya Semarang yang kaya — dari Kota Lama bergaya Eropa hingga Klenteng Sam Poo Kong.........</p>
    </div>
    <div class="card-footer">
      <span>12 Destinasi</span>
      <i class="fa-solid fa-arrow-right"></i>
    </div>
  </a>

  <a href="<?= base_url('/alam') ?>" class="card">
    <div class="card-img-placeholder" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); position: relative; overflow: hidden;">
      <img src="<?= base_url('assets/images/wisata-alam.png') ?>" 
           alt="Wisata Alam"
           style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
      <!-- <span style="position:relative; z-index:1; font-size: 60px; display: flex; align-items: center; justify-content: center; height: 100%; background: rgba(0,0,0,0.3); width: 100%;"></span> -->
    </div>
    <div class="card-body">
      <div class="card-tag" style="background: var(--teal);"><i class="fa-solid fa-tree"></i> Alam</div>
      <div class="card-title">Wisata Alam</div>
      <p class="card-desc">Nikmati keindahan alam Semarang — dari Pantai Marina, Bukit Gombel, hingga Goa Kreo yang memukau..........................</p>
    </div>
    <div class="card-footer">
      <span>8 Destinasi</span>
      <i class="fa-solid fa-arrow-right"></i>
    </div>
  </a>

  <a href="<?= base_url('/kuliner') ?>" class="card">
    <div class="card-img-placeholder" style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); position: relative; overflow: hidden;">
      <img src="<?= base_url('assets/images/wisata-kuliner.png') ?>" 
           alt="Wisata Kuliner"
           style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
      <!-- <span style="position:relative; z-index:1; font-size: 60px; display: flex; align-items: center; justify-content: center; height: 100%; background: rgba(0,0,0,0.3); width: 100%;"></span> -->
    </div>
    <div class="card-body">
      <div class="card-tag pink"><i class="fa-solid fa-bowl-food"></i> Kuliner</div>
      <div class="card-title">Wisata Kuliner</div>
      <p class="card-desc">Cicipi kelezatan khas Semarang — Lumpia, Wingko Babat, Bandeng Presto, Tahu Gimbal, dan masih banyak lagi.</p>
    </div>
    <div class="card-footer">
      <span>24 Kuliner</span>
      <i class="fa-solid fa-arrow-right"></i>
    </div>
  </a>

<!-- <div class="card">
  <div class="card-img-placeholder" style="background: linear-gradient(135deg, #2c2c2c 0%, #1a1a1a 100%); display: flex; align-items: center; justify-content: center;">
    <span style="font-size: 60px;">⚡</span>
  </div>
  <div class="card-body">
    <div class="card-tag" style="background: #555; color: white;"><i class="fa-solid fa-clock"></i> COMING SOON</div>
    <div class="card-title">Segera Hadir</div>
    <p class="card-desc">Nantikan destinasi dan pengalaman baru dari Explore Semarang!</p>
  </div>
  <div class="card-footer">
    <span>Coming Soon</span>
    <i class="fa-solid fa-arrow-right"></i>
  </div>
</div> -->
</div>

<?= $this->endSection() ?>
