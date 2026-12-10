<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';

cek_umum();

$id_user = (int)$_SESSION['id_user'];
$stmt = mysqli_prepare($koneksi, 'SELECT id_user, username, nama, alamat, no_tlp, jk, level FROM `user_no.peserta` WHERE id_user = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    header('Location: ../logout.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Indeks Umum — ukk21_no.peserta</title>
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
        <span><strong><?= e($user['nama']) ?></strong> (@<?= e($user['username']) ?>)</span>
        <span class="badge badge-umum">UMUM</span>
        <a href="../logout.php" class="btn btn-outline btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <main class="container">
    <div class="page-header">
      <div>
        <h1>Halaman Indeks Umum</h1>
        <p>Selamat datang, <strong><?= e($user['nama']) ?></strong>. Anda login dengan privilege <code>umum</code>.</p>
      </div>
    </div>

    <div class="grid-2">
      <section class="card">
        <div class="card-header">
          <strong>Profil Pengguna</strong>
          <span class="badge badge-umum">Level: <?= e($user['level']) ?></span>
        </div>
        <div class="card-body">
          <table>
            <tbody>
              <tr>
                <th style="width:140px;">ID User</th>
                <td>#<?= e($user['id_user']) ?></td>
              </tr>
              <tr>
                <th>Username</th>
                <td><code><?= e($user['username']) ?></code></td>
              </tr>
              <tr>
                <th>Nama</th>
                <td><?= e($user['nama']) ?></td>
              </tr>
              <tr>
                <th>Alamat</th>
                <td><?= e($user['alamat']) ?></td>
              </tr>
              <tr>
                <th>No. Telepon</th>
                <td><?= e($user['no_tlp']) ?></td>
              </tr>
              <tr>
                <th>Jenis Kelamin</th>
                <td><?= $user['jk'] === 'L' ? 'Laki-laki (L)' : 'Perempuan (P)' ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="card">
        <div class="card-header">
          <strong>Hak Akses User Umum</strong>
        </div>
        <div class="card-body">
          <table>
            <thead>
              <tr>
                <th>Fitur</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Login</td>
                <td><span class="badge badge-umum">Diizinkan (&radic;)</span></td>
              </tr>
              <tr>
                <td>Logout</td>
                <td><span class="badge badge-umum">Diizinkan (&radic;)</span></td>
              </tr>
              <tr>
                <td>Halaman Indeks Umum</td>
                <td><span class="badge badge-umum">Diizinkan (&radic;)</span></td>
              </tr>
              <tr>
                <td>CRUD User</td>
                <td><span class="badge" style="background:#fee2e2;color:#991b1b;">Tidak Diizinkan</span></td>
              </tr>
              <tr>
                <td>Halaman Indeks Admin</td>
                <td><span class="badge" style="background:#fee2e2;color:#991b1b;">Tidak Diizinkan</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </main>
</body>
</html>
