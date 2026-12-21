<?php
require_once __DIR__ . '/../koneksi.php';

// Memeriksa ID mahasiswa
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php?page=home");
    exit;
}

$id = (int) $_GET['id'];

// Menghapus data mahasiswa langsung dari database
$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM mahasiswa WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$berhasil = mysqli_stmt_affected_rows($stmt) > 0;

mysqli_stmt_close($stmt);

// Kembali ke halaman utama
header("Location: ../index.php?page=home");
exit;
?>
