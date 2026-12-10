<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';

cek_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'SELECT id_user, username, nama, alamat, no_telp, jk, akses  FROM `usr` WHERE id_user = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = $user['username'];
$nama = $user['nama'];
$alamat = $user['alamat'];
$no_tlp = $user['no_telp'];
$jk = $user['jk'];
$level = $user['level'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_tlp = trim($_POST['no_telp'] ?? '');
    $jk = $_POST['jk'] ?? '';
    $level = $_POST['level'] ?? '';

    if ($username === '' || $nama === '' || $alamat === '' || $no_tlp === '') {
        $error = 'Username, nama, alamat, dan no. telepon wajib diisi.';
    } elseif (strlen($username) > 8 || preg_match('/\s/', $username)) {
        $error = 'Username maksimal 8 karakter dan tidak boleh mengandung spasi.';
    } elseif ($password !== '' && strlen($password) > 8) {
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
        if ($password !== '') {
            $upd = mysqli_prepare(
                $koneksi,
                'UPDATE `user_no.peserta` SET username = ?, password = ?, nama = ?, alamat = ?, no_tlp = ?, jk = ?, level = ? WHERE id_user = ?'
            );
            mysqli_stmt_bind_param($upd, 'sssssssi', $username, $password, $nama, $alamat, $no_tlp, $jk, $level, $id);
        } else {
            $upd = mysqli_prepare(
                $koneksi,
                'UPDATE `user_no.peserta` SET username = ?, nama = ?, alamat = ?, no_tlp = ?, jk = ?, level = ? WHERE id_user = ?'
            );
            mysqli_stmt_bind_param($upd, 'ssssssi', $username, $nama, $alamat, $no_tlp, $jk, $level, $id);
        }

        if (mysqli_stmt_execute($upd)) {
            mysqli_stmt_close($upd);
            header('Location: index.php?status=edit_sukses');
            exit;
        } else {
            if (mysqli_errno($koneksi) === 1062) {
                $error = 'Username sudah digunakan oleh user lain.';
            } else {
                $error = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
            }
            mysqli_stmt_close($upd);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User #<?= (int)$id ?> — ukk21_no.peserta</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand">
        <div class="brand-logo"></div>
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
        <strong>Edit User #<?= (int)$id ?></strong>
      </div>
      <form method="POST" action="edit.php?id=<?= (int)$id ?>" class="card-body">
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
              <span>Password (Opsional)</span>
              <span class="form-hint">Maks. 8</span>
            </label>
            <input type="password" id="password" name="password" class="form-control" maxlength="8" placeholder="Kosongkan jika tidak diubah">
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
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
