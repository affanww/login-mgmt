<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';

cek_admin();

$error = '';
$username = '';
$nama = '';
$alamat = '';
$no_tlp = '';
$jk = 'L';
$level = 'umum';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_tlp = trim($_POST['no_tlp'] ?? '');
    $jk = $_POST['jk'] ?? '';
    $level = $_POST['level'] ?? '';

    if ($username === '' || $password === '' || $nama === '' || $alamat === '' || $no_tlp === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (strlen($username) > 8 || preg_match('/\s/', $username)) {
        $error = 'Username maksimal 8 karakter dan tidak boleh mengandung spasi.';
    } elseif (strlen($password) > 8) {
        $error = 'Password maksimal 8 karakter.';
    } elseif (strlen($nama) > 15) {
        $error = 'Nama maksimal 15 karakter.';
    } elseif (strlen($alamat) > 30) {
        $error = 'Alamat maksimal 30 karakter.';
    } elseif (strlen($no_tlp) > 12 || !preg_match('/^[0-9+\-]+$/', $no_tlp)) {
        $error = 'No. Telepon maksimal 12 karakter dan hanya berisi angka, + atau -.';
    } elseif (!in_array($jk, ['L', 'P'], true)) {
        $error = 'Jenis kelamin tidak valid.';
    } elseif (!in_array($level, ['admin', 'umum'], true)) {
        $error = 'Level user tidak valid.';
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO `usr` (username, password, nama, alamat, no_telp, jk, akses) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'sssssss', $username, $password, $nama, $alamat, $no_tlp, $jk, $level);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: index.php?status=tambah_sukses');
            exit;
        } else {
            if (mysqli_errno($koneksi) === 1062) {
                $error = 'Username sudah digunakan, silakan pilih username lain.';
            } else {
                $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah User</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand">
        <div class="brand-logo">UKK</div>
        <div>
          <div class="brand-title"></div>
          <div class="brand-sub">Aplikasi Administrasi User &bull; Paket 1</div>
        </div>
      </div>
      <div class="user-nav">
        <a href="index.php" class="btn btn-outline btn-sm">&larr; Kembali</a>
        <a href="../logout.php" class="btn btn-outline btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <main class="container" style="max-width: 620px;">
    <section class="card">
      <div class="card-header">
        <strong>Tambah User Baru</strong>
      </div>
      <form method="POST" action="tambah.php" class="card-body">
        <?php if ($error !== ''): ?>
          <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label" for="username">
              <span>Username</span>
              <span class="form-hint">Maks. 8</span>
            </label>
            <input type="text" id="username" name="username" class="form-control" maxlength="8" required value="<?= e($username) ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="password">
              <span>Password</span>
              <span class="form-hint">Maks. 8</span>
            </label>
            <input type="password" id="password" name="password" class="form-control" maxlength="8" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="nama">
            <span>Nama Lengkap</span>
            <span class="form-hint">Maks. 15</span>
          </label>
          <input type="text" id="nama" name="nama" class="form-control" maxlength="15" required value="<?= e($nama) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="alamat">
            <span>Alamat</span>
            <span class="form-hint">Maks. 30</span>
          </label>
          <input type="text" id="alamat" name="alamat" class="form-control" maxlength="30" required value="<?= e($alamat) ?>">
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label" for="no_tlp">
              <span>No. Telepon</span>
              <span class="form-hint">Maks. 12</span>
            </label>
            <input type="text" id="no_tlp" name="no_tlp" class="form-control" maxlength="12" required value="<?= e($no_tlp) ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="jk"><span>Jenis Kelamin (JK)</span></label>
            <select id="jk" name="jk" class="form-control" required>
              <option value="L" <?= $jk === 'L' ? 'selected' : '' ?>>L (Laki-laki)</option>
              <option value="P" <?= $jk === 'P' ? 'selected' : '' ?>>P (Perempuan)</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="level"><span>Level Privilege</span></label>
          <select id="level" name="level" class="form-control" required>
            <option value="umum" <?= $level === 'umum' ? 'selected' : '' ?>>umum</option>
            <option value="admin" <?= $level === 'admin' ? 'selected' : '' ?>>admin</option>
          </select>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 18px;">
          <a href="index.php" class="btn btn-outline">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan User</button>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
