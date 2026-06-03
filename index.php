<!doctype html>
<html lang="en" class="fullscreen-bg">

<head>
    <title>BOOKVERSE MARKETPLACE BUKU & PENGETAHUAN TANPA BATAS</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
	<!-- VENDOR CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/vendor/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="assets/vendor/linearicons/style.css">
	<!-- MAIN CSS -->
	<link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/udinus-theme.css">
	<!-- GOOGLE FONTS -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<!-- Koneksi -->
	<?php
	include 'admin/konfig.php';
	?>
	<!-- ICONS -->
	<link rel="apple-touch-icon" sizes="76x76" href="assets/img/apple-icon.png">
	<link rel="icon" type="image/png" sizes="96x96" href="assets/img/favicon.png">
</head>

<body>
	<!-- cek login -->
	<?php
	if (isset($_GET['pesan'])) {
		if ($_GET['pesan'] == "Gagal") {
			echo "<div class='alert-overlay'><div class='alert alert-danger modern-alert' role='alert'><i class='fa fa-exclamation-triangle'></i> Login Gagal! Username atau Password salah</div></div>";
		}
	}
	?>

	<!-- WRAPPER -->
	<div id="wrapper">
		<div class="login-container">
			<div class="login-card">
				<div class="login-header">
					<div class="logo-container">
						<div class="logo-icon">
							<i class="fa fa-book"></i>
						</div>
						<h1 class="logo-text">BOOKVERSE</h1>
						<p class="logo-subtitle">MARKETPLACE BUKU & PENGETAHUAN TANPA BATAS</p>
					</div>
				</div>
				
				<div class="login-body">
					<form class="login-form" action="cek_login.php" method="post">
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-user"></i></span>
								<input type="text" class="form-control" name="username" placeholder="Username" required>
							</div>
						</div>
						<div class="form-group">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-lock"></i></span>
								<input type="password" class="form-control" name="password" placeholder="Password" required>
							</div>
						</div>
						<div class="form-group">
							<label class="checkbox-container">
								<input type="checkbox">
								<span class="checkmark"></span>
								Ingat saya
							</label>
						</div>
						<button type="submit" class="btn btn-primary btn-login">
							<i class="fa fa-sign-in"></i> Masuk ke Dashboard
						</button>
					</form>
				</div>
				
				<div class="login-footer">
					<div class="features">
						<div class="feature">
							<i class="fa fa-shield"></i>
							<span>Keamanan Terjamin</span>
						</div>
						<div class="feature">
							<i class="fa fa-chart-line"></i>
							<span>Laporan Real-time</span>
						</div>
						<div class="feature">
							<i class="fa fa-mobile"></i>
							<span>Responsive Design</span>
						</div>
					</div>
				</div>
			</div>
			
			<div class="background-decoration">
				<div class="decoration-circle circle-1"></div>
				<div class="decoration-circle circle-2"></div>
				<div class="decoration-circle circle-3"></div>
			</div>
		</div>
	</div>
	<!-- END WRAPPER -->
</body>

</html>