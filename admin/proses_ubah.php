<?php
session_start();
include 'konfig.php';

$id_buku   = (int)($_POST['id'] ?? 0);
$judul     = trim($_POST['judul'] ?? '');
$penerbit  = trim($_POST['id_penerbit'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$tahun     = trim($_POST['tahun'] ?? '');
$harga     = trim($_POST['harga'] ?? '');
$stok      = trim($_POST['stok'] ?? '');

if ($judul == "" || $penerbit == "" || $pengarang == "" || $tahun == "" || $harga == "" || $stok == "") {
    $_SESSION['pesan'] = 'Data tidak boleh kosong.';
    $_SESSION['pesan_type'] = 'danger';
    header("Location: edit_buku.php?id=$id_buku");
    exit;
}

$gambar = $_FILES['gambar']['name'] ?? '';

if ($gambar != "") {
    $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg', 'gif');
    $x = explode('.', $gambar);
    $ekstensi = strtolower(end($x));

    if (!in_array($ekstensi, $ekstensi_diperbolehkan)) {
        $_SESSION['pesan'] = 'Ekstensi gambar yang diperbolehkan: jpg, png, gif.';
        $_SESSION['pesan_type'] = 'danger';
        header("Location: edit_buku.php?id=$id_buku");
        exit;
    }

    $file_tmp = $_FILES['gambar']['tmp_name'];
    $angka_acak = rand(1, 999);
    $nama_gambar_baru = $angka_acak . '-' . $gambar;
    $uploaded = dirname(__DIR__) . "/gambar/";
    move_uploaded_file($file_tmp, $uploaded . $nama_gambar_baru);

    $stmt = mysqli_prepare($koneksi, "UPDATE buku SET judul=?, id_penerbit=?, pengarang=?, tahun_terbit=?, harga=?, stok=?, gambar=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssiisi", $judul, $penerbit, $pengarang, $tahun, $harga, $stok, $nama_gambar_baru, $id_buku);
} else {
    $stmt = mysqli_prepare($koneksi, "UPDATE buku SET judul=?, id_penerbit=?, pengarang=?, tahun_terbit=?, harga=?, stok=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssiii", $judul, $penerbit, $pengarang, $tahun, $harga, $stok, $id_buku);
}

$result = mysqli_stmt_execute($stmt);

if (!$result) {
    $_SESSION['pesan'] = 'Gagal mengubah buku: ' . mysqli_error($koneksi);
    $_SESSION['pesan_type'] = 'danger';
    header("Location: edit_buku.php?id=$id_buku");
} else {
    $_SESSION['pesan'] = 'Buku berhasil diubah.';
    $_SESSION['pesan_type'] = 'success';
    header("Location: buku.php");
}
exit;
?>
