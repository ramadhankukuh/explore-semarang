<?= $this->extend('layouts/layout_clear') ?>
<?= $this->section('content') ?>

<div class="login-page">

  <!-- LEFT PANEL -->
  <div class="login-left">
    <div style="position: relative; z-index: 1; text-align: center;">
      <div style="display: inline-block; background: var(--black); color: var(--yellow); font-family: var(--font-mono); font-size: 10px; font-weight: 700; padding: 5px 14px; border: 2px solid var(--black); text-transform: uppercase; letter-spacing: 2px; margin-bottom: 24px;">
        <i class="fa-solid fa-shield-halved"></i> &nbsp;Admin Access
      </div>
      <h1>EXPLORE<br>SEMARANG</h1>
      <p>Sistem Manajemen Konten</p>

      <!-- Decorative icons -->
      <div style="display: flex; justify-content: center; gap: 20px; margin-top: 40px; font-size: 32px;">
        <span title="Destinasi">🏛️</span>
        <span title="Alam">🌿</span>
        <span title="Kuliner">🍜</span>
      </div>

      <div class="login-dots">
        <span></span>
        <span style="background: rgba(0,0,0,0.3);"></span>
        <span style="background: rgba(0,0,0,0.3);"></span>
      </div>
    </div>
  </div>

  <!-- RIGHT PANEL (FORM) -->
  <div class="login-right">
    <div class="login-box">

      <h2>LOGIN</h2>
      <p class="sub">Masuk sebagai Administrator</p>

      <?php if (session()->getFlashdata('error')): ?>
      <div class="login-error">
        <i class="fa-solid fa-circle-xmark"></i>
        <?= session()->getFlashdata('error') ?>
      </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success" style="margin-bottom: 20px;">
        <i class="fa-solid fa-circle-check"></i>
        <?= session()->getFlashdata('success') ?>
      </div>
      <?php endif; ?>

      <form action="<?= base_url('/login') ?>" method="POST">
        <?= csrf_field() ?>

        <div class="form-group">
          <label><i class="fa-solid fa-user"></i> &nbsp;Username</label>
          <input
            type="text"
            name="username"
            placeholder="Masukkan username..."
            value="<?= old('username') ?>"
            required
            autocomplete="username"
          >
        </div>

        <div class="form-group">
          <label><i class="fa-solid fa-lock"></i> &nbsp;Password</label>
          <input
            type="password"
            name="password"
            placeholder="Masukkan password..."
            required
            autocomplete="current-password"
          >
        </div>

        <button type="submit" class="btn-login-submit">
          <i class="fa-solid fa-right-to-bracket"></i> &nbsp;LOGIN
        </button>

      </form>

      <!-- Hint untuk demo -->
      <!-- <div style="margin-top: 24px; border: 2px solid #222; padding: 14px; background: #111;">
        <p style="font-family: var(--font-mono); font-size: 10px; color: #444; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">
          <i class="fa-solid fa-circle-info" style="color: #333;"></i> Demo Credential
        </p>
        <p style="font-family: var(--font-mono); font-size: 12px; color: #666;">
          User: <span style="color: var(--yellow);">admin</span> &nbsp;|&nbsp;
          Pass: <span style="color: var(--yellow);">admin123</span>
        </p>
      </div> -->

      <a href="<?= base_url('/') ?>" class="login-back">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
      </a>

    </div>
  </div>

</div>

<?= $this->endSection() ?>
