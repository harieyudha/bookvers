<?php
session_start();
include 'konfig.php';

$judul     = trim($_POST['judul'] ?? '');
$penerbit  = trim($_POST['id_penerbit'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$tahun     = trim($_POST['tahun_terbit'] ?? '');
$harga     = trim($_POST['harga'] ?? '');
$stok      = trim($_POST['stok'] ?? '');

if ($judul == "" || $penerbit == "" || $pengarang == "" || $tahun == "" || $harga == "" || $stok == "") {
    $_SESSION['pesan'] = 'Silahkan lengkapi semua data.';
    $_SESSION['pesan_type'] = 'danger';
    header("Location: tambah_buku.php");
    exit;
}

$nama_gambar_baru = "";
$gambar = $_FILES['gambar']['name'] ?? '';

if ($gambar != "") {
    $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg', 'gif');
    $x = explode('.', $gambar);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['gambar']['tmp_name'];
    $angka_acak = rand(1, 999);
    $nama_gambar_baru = $angka_acak . '-' . $gambar;

    if (!in_array($ekstensi, $ekstensi_diperbolehkan)) {
        $_SESSION['pesan'] = 'Ekstensi gambar yang diperbolehkan: jpg, png, gif.';
        $_SESSION['pesan_type'] = 'danger';
        header("Location: tambah_buku.php");
        exit;
    }

    $uploaded = dirname(__DIR__) . "/gambar/";
    move_uploaded_file($file_tmp, $uploaded . $nama_gambar_baru);
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO buku (judul, id_penerbit, pengarang, tahun_terbit, harga, stok, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssssiis", $judul, $penerbit, $pengarang, $tahun, $harga, $stok, $nama_gambar_baru);
$result = mysqli_stmt_execute($stmt);

if (!$result) {
    $_SESSION['pesan'] = 'Gagal menambah buku: ' . mysqli_error($koneksi);
    $_SESSION['pesan_type'] = 'danger';
    header("Location: tambah_buku.php");
} else {
    $_SESSION['pesan'] = 'Buku berhasil ditambahkan.';
    $_SESSION['pesan_type'] = 'success';
    header("Location: buku.php");
}
exit;
?>
