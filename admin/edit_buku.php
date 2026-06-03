<?php
session_start();
include 'konfig.php';
include 'cek.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = mysqli_prepare($koneksi, "SELECT b.*, p.nama_penerbit FROM buku b LEFT JOIN penerbit p ON b.id_penerbit = p.id WHERE b.id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        $_SESSION['pesan'] = 'Data tidak ditemukan.';
        $_SESSION['pesan_type'] = 'danger';
        header("Location: buku.php");
        exit;
    }
} else {
    header("Location: buku.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>BOOKVERSE | Edit Buku</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/vendor/linearicons/style.css">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/udinus-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div id="wrapper">
    <nav class="navbar navbar-default navbar-fixed-top admin-navbar">
        <div class="brand">
            <div class="brand-logo">
                <i class="fa fa-book"></i>
                <span class="brand-text">BOOKVERSE</span>
            </div>
        </div>
        <div class="container-fluid">
            <div class="navbar-btn">
                <button type="button" class="btn-toggle-fullwidth"><i class="lnr lnr-arrow-left-circle"></i></button>
            </div>
            <div id="navbar-menu">
                <ul class="nav navbar-nav navbar-right">
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="fa fa-user-circle"></i>
                            <span><?php echo $_SESSION['nama'] ?></span>
                            <i class="icon-submenu lnr lnr-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="logout.php"><i class="lnr lnr-exit"></i> <span>Keluar</span></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="sidebar-nav" class="sidebar admin-sidebar">
        <div class="sidebar-scroll">
            <nav>
                <ul class="nav">
                    <li><a href="index.php"><i class="lnr lnr-home"></i> <span>Dashboard</span></a></li>
                    <li><a href="buku.php" class="active"><i class="lnr lnr-book"></i> <span>Manajemen Buku</span></a></li>
                    <li><a href="penerbit.php"><i class="lnr lnr-apartment"></i> <span>Penerbit</span></a></li>
                    <li><a href="transaksi.php"><i class="lnr lnr-cart"></i> <span>Transaksi Penjualan</span></a></li>
                    <li><a href="laporan.php"><i class="lnr lnr-chart-bars"></i> <span>Laporan & Analisis</span></a></li>
                    <li><a href="user.php"><i class="lnr lnr-users"></i> <span>Manajemen User</span></a></li>
                    <li class="nav-divider"></li>
                    <li><a href="logout.php"><i class="lnr lnr-exit"></i> <span>Keluar</span></a></li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="main">
        <div class="main-content">
            <div class="container-fluid">
                <div class="row" style="margin-bottom: 30px;">
                    <div class="col-md-12">
                        <div class="welcome-banner">
                            <h2 class="welcome-title">&#9999;&#65039; Edit Buku</h2>
                            <p class="welcome-subtitle">Ubah informasi buku: <strong><?php echo htmlspecialchars($data['judul']); ?></strong></p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8 col-md-offset-2">
                        <div class="panel">
                            <div class="panel-heading">
                                <h3 class="panel-title">Informasi Buku</h3>
                            </div>
                            <div class="panel-body">
                                <?php if (isset($_SESSION['pesan'])): ?>
                                <div class="alert alert-<?php echo $_SESSION['pesan_type'] ?? 'info'; ?> alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    <?php echo $_SESSION['pesan']; unset($_SESSION['pesan']); unset($_SESSION['pesan_type']); ?>
                                </div>
                                <?php endif; ?>

                                <form method="post" action="proses_ubah.php" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fa fa-book"></i> Judul Buku</label>
                                                <input type="text" class="form-control" name="judul" value="<?php echo htmlspecialchars($data['judul']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fa fa-user"></i> Pengarang</label>
                                                <input type="text" class="form-control" name="pengarang" value="<?php echo htmlspecialchars($data['pengarang']); ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fa fa-building"></i> Penerbit</label>
                                                <select class="form-control" name="id_penerbit" required>
                                                    <option value="">-- Pilih Penerbit --</option>
                                                    <?php
                                                    $qp = "SELECT * FROM penerbit ORDER BY nama_penerbit ASC";
                                                    $rp = mysqli_query($koneksi, $qp);
                                                    while ($row_p = mysqli_fetch_array($rp)) {
                                                        $sel = ($data['id_penerbit'] == $row_p['id']) ? 'selected' : '';
                                                        echo '<option value="' . $row_p['id'] . '" ' . $sel . '>' . htmlspecialchars($row_p['nama_penerbit']) . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fa fa-calendar"></i> Tahun Terbit</label>
                                                <input type="number" class="form-control" name="tahun" value="<?php echo htmlspecialchars($data['tahun_terbit']); ?>" min="1900" max="<?php echo date('Y'); ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fa fa-money"></i> Harga (Rp)</label>
                                                <input type="number" class="form-control" name="harga" value="<?php echo htmlspecialchars($data['harga']); ?>" min="0" step="1000" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><i class="fa fa-cubes"></i> Stok</label>
                                                <input type="number" class="form-control" name="stok" value="<?php echo htmlspecialchars($data['stok']); ?>" min="0" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label><i class="fa fa-image"></i> Gambar Cover</label>
                                        <?php if (!empty($data['gambar']) && file_exists("../gambar/" . $data['gambar'])): ?>
                                        <div style="margin-bottom: 10px;">
                                            <img src="../gambar/<?php echo htmlspecialchars($data['gambar']); ?>" style="width: 100px; height: 130px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                            <p style="color: #64748b; font-size: 13px; margin-top: 5px;">Gambar saat ini. Upload baru untuk mengganti.</p>
                                        </div>
                                        <?php endif; ?>
                                        <input type="file" class="form-control" name="gambar" accept="image/*" id="imageInput">
                                        <div id="imagePreview" style="display:none; margin-top:10px;">
                                            <img id="previewImg" src="" alt="Preview" style="max-width:150px; border-radius:8px;">
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top: 20px;">
                                        <div class="col-md-6">
                                            <a href="buku.php" class="btn btn-default btn-lg btn-block">
                                                <i class="fa fa-arrow-left"></i> Kembali
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <button type="submit" class="btn btn-primary btn-lg btn-block">
                                                <i class="fa fa-save"></i> Simpan Perubahan
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="clearfix"></div>
    <footer>
        <div class="container-fluid">
            <p class="copyright">
                &copy; 2024 <strong>BOOKVERSE</strong> - Sistem Manajemen Penjualan Buku Professional
            </p>
        </div>
    </footer>
</div>

<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="../assets/vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="../assets/vendor/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<script src="../assets/scripts/klorofil-common.js"></script>
<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>
