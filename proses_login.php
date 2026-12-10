<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    header('Location: index.php?error=kosong');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'SELECT id_user, username, password, nama, alamat, no_telp, jk, akses FROM `usr` WHERE username = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user || $user['password'] !== $password) {
    header('Location: index.php?error=gagal');
    exit;
}

session_regenerate_id(true);
$_SESSION['id_user'] = (int)$user['id_user'];
$_SESSION['username'] = $user['username'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['akses'] = $user['akses'];

if ($user['akses'] === 'admin') {
    header('Location: admin/index.php');
} else {
    header('Location: umum/index.php');
}
exit;
?>
