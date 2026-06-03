<?php
session_start();
include 'konfig.php';
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM buku WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);

    if (!$result) {
        $_SESSION['pesan'] = 'Gagal menghapus buku: ' . mysqli_error($koneksi);
        $_SESSION['pesan_type'] = 'danger';
    } else {
        $_SESSION['pesan'] = 'Buku berhasil dihapus.';
        $_SESSION['pesan_type'] = 'success';
    }
} else {
    $_SESSION['pesan'] = 'ID tidak valid.';
    $_SESSION['pesan_type'] = 'danger';
}

header("Location: buku.php");
exit;
?>
