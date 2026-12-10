<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/koneksi.php';

// Jika sudah login, langsung arahkan ke halaman indeks sesuai level
if (isset($_SESSION['id_user']) && isset($_SESSION['akses'])) {
    if ($_SESSION['akses'] === 'admin') {
        header('Location: admin/index.php');
        exit;
    } else {
        header('Location: umum/index.php');
        exit;
    }
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — ukk21_no.peserta</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="login-wrapper">
    <div class="card" style="width: 100%; max-width: 420px;">
      <div class="card-body" style="padding: 28px;">
        <div class="brand" style="margin-bottom: 18px;">
          <div class="brand-logo" style="width: 42px; height: 42px;">UKK</div>
          <div>
            <div class="brand-title">Aplikasi Administrasi User</div>
            <div class="brand-sub">Site: <code>ukk21_no.peserta</code></div>
          </div>
        </div>

        <?php if ($error === 'kosong'): ?>
          <div class="alert alert-error">Username dan password wajib diisi.</div>
        <?php elseif ($error === 'gagal'): ?>
          <div class="alert alert-error">Username atau password salah.</div>
        <?php elseif ($error === 'logout'): ?>
          <div class="alert alert-success">Anda berhasil logout.</div>
        <?php endif; ?>

        <form method="POST" action="proses_login.php">
          <div class="form-group">
            <label class="form-label" for="username">
              <span>Username</span>
              <span class="form-hint">Maks. 8 karakter</span>
            </label>
            <input type="text" id="username" name="username" class="form-control" maxlength="8" required autofocus placeholder="Masukkan username">
          </div>

          <div class="form-group">
            <label class="form-label" for="password">
              <span>Password</span>
              <span class="form-hint">Maks. 8 karakter</span>
            </label>
            <input type="password" id="password" name="password" class="form-control" maxlength="8" required placeholder="Masukkan password">
          </div>

          <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px;">Login</button>
        </form>

        <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border); font-size: 12px; color: var(--text-muted);">
          <strong>Akun Demo Bawaan:</strong><br>
          &bull; Admin: <code>admin</code> / <code>admin123</code><br>
          &bull; User Umum: <code>user1</code> / <code>user123</code>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
