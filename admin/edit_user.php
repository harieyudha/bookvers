<?php
session_start();
include 'konfig.php';
include 'cek.php';

if (isset($_GET['username'])) {
    $username = $_GET['username'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        $_SESSION['pesan'] = 'User tidak ditemukan.';
        $_SESSION['pesan_type'] = 'danger';
        header("Location: user.php");
        exit;
    }
} else {
    header("Location: user.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>BOOKVERSE | Edit User</title>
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
                    <li><a href="buku.php"><i class="lnr lnr-book"></i> <span>Manajemen Buku</span></a></li>
                    <li><a href="penerbit.php"><i class="lnr lnr-apartment"></i> <span>Penerbit</span></a></li>
                    <li><a href="transaksi.php"><i class="lnr lnr-cart"></i> <span>Transaksi Penjualan</span></a></li>
                    <li><a href="laporan.php"><i class="lnr lnr-chart-bars"></i> <span>Laporan & Analisis</span></a></li>
                    <li><a href="user.php" class="active"><i class="lnr lnr-users"></i> <span>Manajemen User</span></a></li>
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
                            <h2 class="welcome-title">&#9999;&#65039; Edit User</h2>
                            <p class="welcome-subtitle">Ubah data pengguna: <strong><?php echo htmlspecialchars($data['username']); ?></strong></p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-md-offset-3">
                        <div class="panel">
                            <div class="panel-heading">
                                <h3 class="panel-title">Informasi User</h3>
                            </div>
                            <div class="panel-body">
                                <?php if (isset($_SESSION['pesan'])): ?>
                                <div class="alert alert-<?php echo $_SESSION['pesan_type'] ?? 'info'; ?> alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                    <?php echo $_SESSION['pesan']; unset($_SESSION['pesan']); unset($_SESSION['pesan_type']); ?>
                                </div>
                                <?php endif; ?>

                                <form method="post" action="proses_ubah_user.php">
                                    <input type="hidden" name="username_lama" value="<?php echo htmlspecialchars($data['username']); ?>">

                                    <div class="form-group">
                                        <label><i class="fa fa-user"></i> Username</label>
                                        <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label><i class="fa fa-id-card"></i> Nama Lengkap</label>
                                        <input type="text" class="form-control" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label><i class="fa fa-lock"></i> Password Baru <small style="color:#94a3b8;">(kosongkan jika tidak ingin mengubah)</small></label>
                                        <input type="password" class="form-control" name="password" placeholder="Password baru...">
                                    </div>

                                    <div class="form-group">
                                        <label><i class="fa fa-shield"></i> Hak Akses</label>
                                        <select class="form-control" name="hak_akses">
                                            <option value="admin" <?php echo $data['hak_akses'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                            <option value="user" <?php echo $data['hak_akses'] == 'user' ? 'selected' : ''; ?>>User</option>
                                        </select>
                                    </div>

                                    <div class="row" style="margin-top: 20px;">
                                        <div class="col-md-6">
                                            <a href="user.php" class="btn btn-default btn-lg btn-block">
                                                <i class="fa fa-arrow-left"></i> Kembali
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <button type="submit" class="btn btn-primary btn-lg btn-block">
                                                <i class="fa fa-save"></i> Simpan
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
            <p class="copyright">&copy; 2024 <strong>BOOKVERSE</strong></p>
        </div>
    </footer>
</div>

<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="../assets/vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="../assets/vendor/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<script src="../assets/scripts/klorofil-common.js"></script>
</body>
</html>
