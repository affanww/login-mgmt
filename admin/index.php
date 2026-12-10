<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';

cek_admin();

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$filter_level = isset($_GET['akses']) ? trim($_GET['akses']) : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$sql = 'SELECT id_user, username, nama, alamat, no_telp, jk, akses FROM `usr` WHERE 1=1';
$types = '';
$params = [];

if ($cari !== '') {
    $sql .= ' AND (username LIKE ? OR nama LIKE ? OR alamat LIKE ? OR no_telp LIKE ?)';
    $term = '%' . $cari . '%';
    $types .= 'ssss';
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if ($filter_level === 'admin' || $filter_level === 'umum') {
    $sql .= ' AND level = ?';
    $types .= 's';
    $params[] = $filter_level;
}

$sql .= ' ORDER BY id_user ASC';

$stmt = mysqli_prepare($koneksi, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Indeks Admin — ukk21_no.peserta</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand">
        <div class="brand-logo">UKK</div>
        <div>
          <div class="brand-title">ukk21_no.peserta</div>
          <div class="brand-sub">Aplikasi Administrasi User &bull; Paket 1</div>
        </div>
      </div>
      <div class="user-nav">
        <span><strong><?= e($_SESSION['nama']) ?></strong> (@<?= e($_SESSION['username']) ?>)</span>
        <span class="badge badge-admin">ADMIN</span>
        <a href="../logout.php" class="btn btn-outline btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <main class="container">
    <div class="page-header">
      <div>
        <h1>Halaman Indeks Admin</h1>
        <p>Kelola data pengguna pada tabel <code>user_no.peserta</code> (Create, Read, Update, Delete).</p>
      </div>
      <a href="tambah.php" class="btn btn-primary">+ Tambah User</a>
    </div>

    <?php if ($status === 'tambah_sukses'): ?>
      <div class="alert alert-success">User baru berhasil ditambahkan.</div>
    <?php elseif ($status === 'edit_sukses'): ?>
      <div class="alert alert-success">Data user berhasil diperbarui.</div>
    <?php elseif ($status === 'hapus_sukses'): ?>
      <div class="alert alert-success">User berhasil dihapus.</div>
    <?php elseif ($status === 'hapus_sendiri'): ?>
      <div class="alert alert-error">Tidak dapat menghapus akun admin yang sedang login.</div>
    <?php endif; ?>

    <section class="card">
      <div class="card-header">
        <strong>Daftar User (<?= count($users) ?>)</strong>
        <form method="GET" action="index.php" class="filter-form">
          <input type="text" name="cari" class="form-control" style="width: 210px;" placeholder="Cari username, nama, alamat..." value="<?= e($cari) ?>">
          <select name="level" class="form-control" style="width: 140px;">
            <option value="">Semua Level</option>
            <option value="admin" <?= $filter_level === 'admin' ? 'selected' : '' ?>>admin</option>
            <option value="umum" <?= $filter_level === 'umum' ? 'selected' : '' ?>>umum</option>
          </select>
          <button type="submit" class="btn btn-outline btn-sm">Filter</button>
          <?php if ($cari !== '' || $filter_level !== ''): ?>
            <a href="index.php" class="btn btn-outline btn-sm">Reset</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No. Telepon</th>
              <th>JK</th>
              <th>Level</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($users) === 0): ?>
              <tr>
                <td colspan="8" style="text-align:center;padding:24px;color:var(--text-muted);">Data user tidak ditemukan.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td><strong>#<?= e($u['id_user']) ?></strong></td>
                  <td><code><?= e($u['username']) ?></code></td>
                  <td><?= e($u['nama']) ?></td>
                  <td><?= e($u['alamat']) ?></td>
                  <td><?= e($u['no_telp']) ?></td>
                  <td><span class="badge <?= $u['jk'] === 'L' ? 'badge-l' : 'badge-p' ?>"><?= e($u['jk']) ?></span></td>
                  <td><span class="badge <?= $u['akses'] === 'admin' ? 'badge-admin' : 'badge-umum' ?>"><?= e($u['akses']) ?></span></td>
                  <td style="white-space: nowrap;">
                    <a href="edit.php?id=<?= (int)$u['id_user'] ?>" class="btn btn-outline btn-sm">Edit</a>
                    <?php if ((int)$u['id_user'] !== (int)$_SESSION['id_user']): ?>
                      <a href="hapus.php?id=<?= (int)$u['id_user'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus user @<?= e($u['username']) ?>?');">Hapus</a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
