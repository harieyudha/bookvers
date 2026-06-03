<?php
include 'konfig.php';
$username = isset($_GET["username"]) ? $_GET["username"] : '';

if ($username && $username !== 'admin') {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM user WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    $result = mysqli_stmt_execute($stmt);

    if(!$result){
        die("Gagal menghapus user: ". mysqli_error($koneksi));
    } else {
        echo "<script>\n            alert('User berhasil dihapus');\n            window.location= 'user.php';\n        <\/script>";
    }
} else {
    echo "<script>\n        alert('Username tidak valid atau tidak boleh menghapus admin!');\n        window.location= 'user.php';\n    <\/script>";
}
?>
