<?= $this->extend('layouts/layout') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <div>
    <h2>PENGATURAN</h2>
    <p><i class="fa-solid fa-sliders"></i> &nbsp;Konfigurasi website Explore Semarang</p>
  </div>
  <div class="page-header-icon"><i class="fa-solid fa-sliders"></i></div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">

  <!-- General Settings -->
  <div style="border: var(--border); padding: 28px; background: var(--white); box-shadow: var(--shadow);">
    <div style="font-family: var(--font-display); font-size: 24px; margin-bottom: 20px; border-bottom: 3px solid var(--black); padding-bottom: 10px;">
      <i class="fa-solid fa-gear" style="color: var(--yellow);"></i> UMUM
    </div>
    <?php
    $settings = [
      ['Nama Website','Explore Semarang','text'],
      ['Tagline','Kota Atlas & Kuliner','text'],
      ['Email Kontak','admin@exploresemarang.id','email'],
      ['No. WhatsApp','+62 812-3456-7890','text'],
    ];
    foreach ($settings as $s):
    ?>
    <div style="margin-bottom: 16px;">
      <label style="font-family: var(--font-mono); font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 6px; font-weight: 700;"><?= $s[0] ?></label>
      <input type="<?= $s[2] ?>" value="<?= $s[1] ?>" style="width: 100%; padding: 10px 12px; border: 2px solid #333; font-family: var(--font-body); font-size: 14px; outline: none; background: var(--white);">
    </div>
    <?php endforeach; ?>
    <button class="btn-login" style="background: var(--teal); border-color: var(--teal); color: var(--black); margin-top: 8px;">
      <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
    </button>
  </div>

  <!-- User Settings -->
  <div style="border: var(--border); padding: 28px; background: var(--white); box-shadow: var(--shadow);">
    <div style="font-family: var(--font-display); font-size: 24px; margin-bottom: 20px; border-bottom: 3px solid var(--black); padding-bottom: 10px;">
      <i class="fa-solid fa-user-shield" style="color: var(--orange);"></i> ADMIN
    </div>

    <div style="border: 2px solid #333; padding: 16px; background: #f9f9f0; margin-bottom: 20px;">
      <div style="display: flex; align-items: center; gap: 12px;">
        <div style="width: 48px; height: 48px; background: var(--yellow); border: 2px solid var(--black); display: flex; align-items: center; justify-content: center; font-size: 20px;">
          <i class="fa-solid fa-user-tie"></i>
        </div>
        <div>
          <div style="font-family: var(--font-display); font-size: 22px;"><?= strtoupper(esc(session()->get('username'))) ?></div>
          <div style="font-family: var(--font-mono); font-size: 11px; color: #888;">Role: Administrator &nbsp;|&nbsp; Status: <span style="color: #22c55e; font-weight: 700;">Aktif</span></div>
        </div>
      </div>
    </div>

    <div style="margin-bottom: 16px;">
      <label style="font-family: var(--font-mono); font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 6px; font-weight: 700;">Password Baru</label>
      <input type="password" placeholder="••••••••" style="width: 100%; padding: 10px 12px; border: 2px solid #333; font-family: var(--font-body); font-size: 14px; outline: none; background: var(--white);">
    </div>
    <div style="margin-bottom: 16px;">
      <label style="font-family: var(--font-mono); font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 6px; font-weight: 700;">Konfirmasi Password</label>
      <input type="password" placeholder="••••••••" style="width: 100%; padding: 10px 12px; border: 2px solid #333; font-family: var(--font-body); font-size: 14px; outline: none; background: var(--white);">
    </div>
    <button class="btn-logout" style="margin-top: 8px;">
      <i class="fa-solid fa-key"></i> Ganti Password
    </button>
  </div>

</div>

<?= $this->endSection() ?>
