<?php
session_start();
include 'konfig.php';

$username_lama = trim($_POST['username_lama'] ?? '');
$username      = trim($_POST['username'] ?? '');
$nama          = trim($_POST['nama'] ?? '');
$password      = trim($_POST['password'] ?? '');
$hak_akses     = trim($_POST['hak_akses'] ?? '');

if ($username == "" || $nama == "" || $hak_akses == "") {
    $_SESSION['pesan'] = 'Data tidak boleh kosong.';
    $_SESSION['pesan_type'] = 'danger';
    header("Location: edit_user.php?username=" . urlencode($username_lama));
    exit;
}

if ($password != "") {
    $stmt = mysqli_prepare($koneksi, "UPDATE user SET username=?, nama=?, password=?, hak_akses=? WHERE username=?");
    mysqli_stmt_bind_param($stmt, "sssss", $username, $nama, $password, $hak_akses, $username_lama);
} else {
    $stmt = mysqli_prepare($koneksi, "UPDATE user SET username=?, nama=?, hak_akses=? WHERE username=?");
    mysqli_stmt_bind_param($stmt, "ssss", $username, $nama, $hak_akses, $username_lama);
}

$result = mysqli_stmt_execute($stmt);

if (!$result) {
    $_SESSION['pesan'] = 'Gagal mengubah user: ' . mysqli_error($koneksi);
    $_SESSION['pesan_type'] = 'danger';
    header("Location: edit_user.php?username=" . urlencode($username_lama));
} else {
    $_SESSION['pesan'] = 'User berhasil diubah.';
    $_SESSION['pesan_type'] = 'success';
    header("Location: user.php");
}
exit;
?>
