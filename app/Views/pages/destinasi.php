<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>

<!-- PAGE HEADER -->
<div class="page-header">
  <div>
    <h2>DESTINASI</h2>
    <p><i class="fa-solid fa-map-location-dot"></i> &nbsp;Temukan tempat wisata terbaik di Kota Semarang</p>
  </div>
  <div class="page-header-icon"><i class="fa-solid fa-map-location-dot"></i></div>
</div>

<!-- FILTER BAR -->
<div style="display: flex; gap: 10px; margin-bottom: 28px; flex-wrap: wrap;">
  <button onclick="filterCards('all', this)" class="btn-login" style="background: var(--black); color: var(--yellow);">
    <i class="fa-solid fa-border-all"></i> Semua
  </button>
  <button onclick="filterCards('sejarah', this)" class="btn-login" style="background: var(--blue); color: var(--white); border-color: var(--blue);">
    <i class="fa-solid fa-landmark"></i> Sejarah
  </button>
  <button onclick="filterCards('budaya', this)" class="btn-login" style="background: var(--orange); color: var(--white); border-color: var(--orange);">
    <i class="fa-solid fa-masks-theater"></i> Budaya
  </button>
  <button onclick="filterCards('religi', this)" class="btn-login" style="background: var(--teal); color: var(--black); border-color: var(--teal);">
    <i class="fa-solid fa-place-of-worship"></i> Religi
  </button>
</div>

<!-- DESTINASI GRID -->
<div class="cards-grid" id="destinasiGrid">

  <?php
  $destinasi = [
    [
      'nama'=>'Lawang Sewu', 
      'tag'=>'Sejarah', 
      'cat'=>'sejarah', 
      'color'=>'blue', 
      'desc'=>'Gedung bersejarah era kolonial Belanda. Dikenal sebagai "Gedung Seribu Pintu" yang penuh dengan cerita sejarah dan misteri.', 
      'rating'=>'4.8', 
      'harga'=>'Rp 10.000',
      'img' => base_url('assets/images/destinasi/lawang-sewu.png')
    ],
    [
      'nama'=>'Kota Lama', 
      'tag'=>'Budaya', 
      'cat'=>'budaya', 
      'color'=>'orange', 
      'desc'=>'Kawasan bersejarah yang menjadi Little Netherlands-nya Semarang. Dipenuhi gedung-gedung bergaya Eropa abad ke-18 yang memukau.', 
      'rating'=>'4.7', 
      'harga'=>'Gratis',
      'img' => base_url('assets/images/destinasi/kota-lama.png')
    ],
    [
      'nama'=>'Sam Poo Kong', 
      'tag'=>'Religi', 
      'cat'=>'religi', 
      'color'=>'', 
      'desc'=>'Klenteng Tionghoa tertua di Semarang, didirikan untuk mengenang pelayaran laksamana Cheng Ho. Arsitektur megah bergaya Tiongkok.', 
      'rating'=>'4.6', 
      'harga'=>'Rp 5.000',
      'img' => base_url('assets/images/destinasi/sam-poo-kong.png')
    ],
    [
      'nama'=>'Tugu Muda', 
      'tag'=>'Sejarah', 
      'cat'=>'sejarah', 
      'color'=>'blue', 
      'desc'=>'Monumen ikonik di jantung kota Semarang. Dibangun untuk memperingati pertempuran lima hari melawan Jepang tahun 1945.', 
      'rating'=>'4.5', 
      'harga'=>'Gratis',
      'img' => base_url('assets/images/destinasi/tugu-muda.png')
    ],
    [
      'nama'=>'Masjid Agung Semarang', 
      'tag'=>'Religi', 
      'cat'=>'religi', 
      'color'=>'', 
      'desc'=>'Masjid megah dengan arsitektur Islam modern di Simpang Lima. Salah satu masjid terbesar di Jawa Tengah.', 
      'rating'=>'4.7', 
      'harga'=>'Gratis',
      'img' => base_url('assets/images/destinasi/majt.png')
    ],
    [
      'nama'=>'Museum Ronggowarsito', 
      'tag'=>'Budaya', 
      'cat'=>'budaya', 
      'color'=>'orange', 
      'desc'=>'Museum terbesar di Jawa Tengah yang menyimpan ribuan koleksi benda purbakala, seni, dan budaya Jawa yang berharga.', 
      'rating'=>'4.3', 
      'harga'=>'Rp 5.000',
      'img' => base_url('assets/images/destinasi/museum-ronggowarsito.png')
    ],
  ];
  foreach ($destinasi as $d):
  ?>
  <div class="card" data-cat="<?= $d['cat'] ?>">
    <div class="card-img-placeholder" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); position: relative; overflow: hidden;">
      <img src="<?= $d['img'] ?>" 
           alt="<?= $d['nama'] ?>"
           style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0;">
    </div>
    <div class="card-body">
      <div class="card-tag <?= $d['color'] ?>"><i class="fa-solid fa-tag"></i> <?= $d['tag'] ?></div>
      <div class="card-title"><?= $d['nama'] ?></div>
      <p class="card-desc"><?= $d['desc'] ?></p>
    </div>
    <div class="card-footer">
      <span><i class="fa-solid fa-star" style="color: var(--yellow);"></i> <?= $d['rating'] ?></span>
      <span><?= $d['harga'] ?></span>
    </div>
  </div>
  <?php endforeach; ?>

</div>

<script>
function filterCards(cat, btn) {
  const cards = document.querySelectorAll('#destinasiGrid .card');
  cards.forEach(c => {
    if (cat === 'all' || c.dataset.cat === cat) {
      c.style.display = 'block';
    } else {
      c.style.display = 'none';
    }
  });
}
</script>

<?= $this->endSection() ?>