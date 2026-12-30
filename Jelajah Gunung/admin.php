<?php
session_start();

include "koneksi.php";

// check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
	header("location:login.php");
}
?>

<!doctype html>
<html lang="id">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Jelajah Gunung | Admin</title>
	<link rel="icon" href="img/Pendaki gunung.jpeg" />
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<link
		href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
		rel="stylesheet" />
	<link
		rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
	<link
		href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap"
		rel="stylesheet" />
	<style>
		body {
			font-family: "Poppins", sans-serif;
		}

		.bg-nature {
			background-color: #e8f5e9;
		}
	</style>
</head>

<body class="d-flex flex-column min-vh-100">
	<!-- nav begin -->
	<nav class="navbar navbar-expand-sm sticky-top bg-nature shadow-sm">
		<div class="container">
			<a class="navbar-brand fw-bold" target="_blank" href=".">Jelajah Gunung</a>
			<button
				class="navbar-toggler"
				type="button"
				data-bs-toggle="collapse"
				data-bs-target="#navbarSupportedContent"
				aria-controls="navbarSupportedContent"
				aria-expanded="false"
				aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
					<li class="nav-item">
						<a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="admin.php?page=article">Article</a>
					</li>
					<li class="nav-item dropdown">
						<a
							class="nav-link dropdown-toggle text-success fw-bold"
							href="#"
							role="button"
							data-bs-toggle="dropdown"
							aria-expanded="false">
							<?= $_SESSION['username'] ?>
						</a>
						<ul class="dropdown-menu">
							<li><a class="dropdown-item" href="logout.php">Logout</a></li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</nav>
	<!-- nav end -->

	<!-- content begin -->
	<section id="content" class="p-5">
		<div class="container">
			<?php
			if (isset($_GET['page'])) {
			?>
				<h4 class="lead display-6 pb-2 border-bottom border-success-subtle"><?= ucfirst($_GET['page']) ?></h4>
			<?php
				include($_GET['page'] . ".php");
			} else {
			?>
				<h4 class="lead display-6 pb-2 border-bottom border-success-subtle">Dashboard</h4>
			<?php
				include("dashboard.php");
			}
			?>
		</div>
	</section>
	<!-- content end -->

	<!-- footer begin -->
	<footer class="text-center p-3 bg-nature mt-auto">
		<div>
			<a href="https://www.instagram.com/nadhilsprr"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
			<a href="https://twitter.com/udinusofficial"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
			<a href="https://wa.me/+62895421237500"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
		</div>
		<div>Nadhila Septyasa P. R. &copy; 2026</div>
	</footer>
	<!-- footer end -->

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>