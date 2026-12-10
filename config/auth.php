<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Pastikan user sudah login. Jika belum, arahkan ke halaman login.
 */
function cek_login($redirect_to = '../index.php') {
    if (!isset($_SESSION['id_user']) || !isset($_SESSION['akses'])) {
        header('Location: ' . $redirect_to);
        exit;
    }
}

/**
 * Pastikan user yang login memiliki level 'admin'.
 * Jika level 'umum', tampilkan status 403 Akses Ditolak.
 */
function cek_admin() {
    cek_login('../index.php');
    if ($_SESSION['akses'] !== 'admin') {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Akses Ditolak</title>';
        echo '<link rel="stylesheet" href="../assets/style.css"></head><body>';
        echo '<main class="container" style="max-width:520px;margin-top:60px;">';
        echo '<div class="card"><div class="card-body" style="text-align:center;">';
        echo '<h2 style="color:#dc2626;margin-top:0;">403 - Akses Ditolak</h2>';
        echo '<p>Halaman Indeks Admin dan CRUD User hanya dapat diakses oleh Admin.</p>';
        echo '<a href="../umum/index.php" class="btn btn-primary">Kembali ke Indeks Umum</a>';
        echo '</div></div></main></body></html>';
        exit;
    }
}

/**
 * Pastikan user yang login memiliki level 'umum'.
 * Jika level 'admin', tampilkan status 403 Akses Ditolak.
 */
function cek_umum() {
    cek_login('../index.php');
    if ($_SESSION['akses'] !== 'umum') {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Akses Ditolak</title>';
        echo '<link rel="stylesheet" href="../assets/style.css"></head><body>';
        echo '<main class="container" style="max-width:520px;margin-top:60px;">';
        echo '<div class="card"><div class="card-body" style="text-align:center;">';
        echo '<h2 style="color:#dc2626;margin-top:0;">403 - Akses Ditolak</h2>';
        echo '<p>Halaman Indeks Umum khusus untuk akun dengan level Umum.</p>';
        echo '<a href="../admin/index.php" class="btn btn-primary">Kembali ke Indeks Admin</a>';
        echo '</div></div></main></body></html>';
        exit;
    }
}
?>
