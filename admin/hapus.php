<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';

cek_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($id === (int)$_SESSION['id_user']) {
    header('Location: index.php?status=hapus_sendiri');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'DELETE FROM `usr WHERE id_user = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php?status=hapus_sukses');
exit;
?>
