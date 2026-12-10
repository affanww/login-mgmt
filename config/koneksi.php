<?php
// Konfigurasi koneksi database MySQL sesuai soal UKK
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'praktik';

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');

/**
 * Helper untuk mengamankan output HTML dari karakter berbahaya (XSS).
 */
function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}
?>
