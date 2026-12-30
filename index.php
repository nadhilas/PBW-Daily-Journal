<?php
include "koneksi.php";
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Jelajah Gunung - Pariwisata</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet" />

  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap"
    rel="stylesheet" />

  <style>
    html {
      scroll-behavior: smooth;
    }

    .bg-nature {
      background-color: #e8f5e9;
    }

    body {
      font-family: "Poppins", sans-serif;
      color: #333;
      transition:
        background-color 0.3s,
        color 0.3s;
    }

    .navbar-nav .nav-link {
      color: #555 !important;
    }

    .navbar-nav .nav-link:hover {
      color: #019d09 !important;
    }

    .section-title {
      font-weight: bold;
      text-transform: capitalize;
      margin-bottom: 2rem;
      margin-top: 3rem;
    }

    .hero-title {
      font-weight: 800;
      color: #2e7d32;
    }

    .hero-img {
      max-height: 400px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card {
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      transition:
        transform 0.3s,
        background-color 0.3s,
        color 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-header.bg-senin {
      background-color: #4caf50;
      color: white;
    }

    .card-header.bg-selasa {
      background-color: #8bc34a;
      color: white;
    }

    .card-header.bg-rabu {
      background-color: #cddc39;
      color: white;
    }

    .card-header.bg-kamis {
      background-color: #ffc107;
      color: white;
    }

    .card-header.bg-jumat {
      background-color: #fce324;
      color: white;
    }

    .gallery-img {
      height: 500px;
      object-fit: cover;
      border-radius: 10px;
    }

    .footer-icons a {
      color: #333;
      font-size: 1.5rem;
      margin: 0 10px;
      transition: color 0.3s;
    }

    .footer-icons a:hover {
      color: #2e7d32;
    }

    #profile table {
      --bs-table-bg: transparent;
      --bs-table-color: inherit;
    }

    .bg-card-dark {
      background-color: #343a40 !important;
      border: 1px solid #495057 !important;
    }

    body.bg-dark,
    body.bg-dark h1,
    body.bg-dark h2,
    body.bg-dark h4,
    body.bg-dark h5,
    body.bg-dark p,
    body.bg-dark th,
    body.bg-dark td,
    body.bg-dark .hero-title {
      color: #ffffff !important;
    }

    body.bg-dark .text-muted,
    body.bg-dark small {
      color: #e0e0e0 !important;
    }

    body.bg-dark .footer-icons a {
      color: #ffffff;
    }

    body.bg-dark .footer-icons a:hover {
      color: #81c784;
    }

    #scrollTopBtn {
      position: fixed;
      bottom: 25px;
      right: 25px;
      z-index: 999;
      width: 45px;
      height: 45px;
      display: none;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
    }
  </style>
</head>

<body>
  <nav
    class="navbar navbar-expand-lg navbar-light bg-white py-3 sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">Jelajah Gunung</a>

      <div
        class="d-flex align-items-center order-lg-last ms-auto ms-lg-3 me-2 me-lg-0">
        <button id="darkBtn" class="btn btn-dark me-1" title="Dark Mode">
          <i class="fa-solid fa-moon"></i>
        </button>
        <button id="lightBtn" class="btn btn-danger" title="Light Mode">
          <i class="fa-solid fa-sun"></i>
        </button>
      </div>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
        aria-controls="navbarNav"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div
        class="collapse navbar-collapse justify-content-end"
        id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#article">Article</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#profile">Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="nature-section bg-nature py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0 pe-lg-5">
          <h1 class="display-4 hero-title mb-3">
            Taklukkan Puncak, Ciptakan Kenangan, Setiap Waktu
          </h1>
          <p class="lead text-muted">
            Mencatat dan membagikan setiap petualangan mendaki gunung Anda.
            Temukan inspirasi perjalanan dari alam yang tak tergantikan.
          </p>
          <p class="mb-0">
            <span id="tanggal"></span> <span id="jam"></span>
          </p>
        </div>
        <div class="col-lg-6 text-center text-lg-end">
          <img
            src="img/Pendaki gunung.jpeg"
            alt="Pendaki Gunung"
            class="img-fluid hero-img" />
        </div>
      </div>
    </div>
  </section>

  <section id="article" class="text-center py-5">
    <div class="container">
      <h2 class="section-title">article</h2>

      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);

        while ($row = $hasil->fetch_assoc()) {
        ?>
          <!-- col begin -->
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['judul'] ?>" />
              <div class="card-body">
                <h5 class="card-title fw-bold"><?= $row['judul'] ?></h5>
                <p class="card-text">
                  <?= $row['isi'] ?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?= $row['tanggal'] ?></small>
              </div>
            </div>
          </div>
          <!-- col end -->
        <?php
        }
        ?>
      </div>
    </div>
  </section>

  <section id="gallery" class="bg-nature py-5 mb-5">
    <div class="container">
      <h2 class="text-center section-title mt-0">gallery</h2>

      <div
        id="carouselExampleIndicators"
        class="carousel slide"
        data-bs-ride="carousel">
        <div class="carousel-inner shadow">
          <div class="carousel-item active">
            <img
              src="img/Pemandangan gunung.jpeg"
              class="d-block w-100 gallery-img"
              alt="Gallery 1" />
          </div>
          <div class="carousel-item">
            <img
              src="img/Pemandangan gunung 2.jpeg"
              class="d-block w-100 gallery-img"
              alt="Gallery 2" />
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#carouselExampleIndicators"
          data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#carouselExampleIndicators"
          data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </section>

  <section id="schedule" class="py-5">
    <div class="container">
      <h2 class="text-center section-title">Jadwal Kuliah</h2>
      <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4 text-center">
        <div class="col">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-senin fw-bold">Senin</div>
            <div class="card-body">
              <p class="mb-1"><strong>09:30 - 12:00</strong></p>
              <p class="mb-0">
                Rekayasa Perangkat Lunak<br /><small class="text-muted">Ruang H.4.10</small>
              </p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-selasa fw-bold">Selasa</div>
            <div class="card-body">
              <p class="mb-1"><strong>07:00 - 08:40</strong></p>
              <p class="mb-3">
                Technopreneurship<br /><small class="text-muted">Ruang H.5.2</small>
              </p>
              <p class="mb-1"><strong>08:40 - 10:20</strong></p>
              <p class="mb-3">
                Pendidikan Kewarganegaraan<br /><small class="text-muted">Kulino</small>
              </p>
              <p class="mb-1"><strong>12:30 - 15:00</strong></p>
              <p class="mb-0">
                Logika Informatika<br /><small class="text-muted">Ruang H.3.1</small>
              </p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-rabu fw-bold">Rabu</div>
            <div class="card-body">
              <p class="mb-1"><strong>09:30 - 12:00</strong></p>
              <p class="mb-3">
                Sistem Operasi<br /><small class="text-muted">Ruang H.4.1</small>
              </p>
              <p class="mb-1"><strong>14:10 - 15:50</strong></p>
              <p class="mb-0">
                Pemrograman Berbasis web<br /><small class="text-muted">Ruang D.2.K</small>
              </p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-kamis fw-bold">Kamis</div>
            <div class="card-body">
              <p class="mb-1"><strong>07:00 - 08:40</strong></p>
              <p class="mb-3">
                Basis Data<br /><small class="text-muted">Ruang H.5.2</small>
              </p>
              <p class="mb-1"><strong>09:30 - 12:00</strong></p>
              <p class="mb-0">
                Probabilitas dan Statistik<br /><small class="text-muted">Ruang H.4.2</small>
              </p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-jumat fw-bold">Jumat</div>
            <div class="card-body">
              <p class="mb-1"><strong>10:20 - 12:00</strong></p>
              <p class="mb-0">
                Basis Data<br /><small class="text-muted">Ruang D.3.M</small>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="profile" class="bg-nature py-5 mb-5">
    <div class="container">
      <h2 class="text-center section-title mt-0">Profil Mahasiswa</h2>
      <div class="row align-items-center justify-content-center mt-4">
        <div class="col-md-4 text-center mb-4 mb-md-0">
          <img
            src="img/pp.jpeg"
            alt="Foto Profil"
            class="img-fluid rounded-circle shadow"
            style="
              width: 250px;
              height: 250px;
              object-fit: cover;
              border: 5px solid white;
            " />
        </div>
        <div class="col-md-7">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
              <h4 class="text-center fw-bold mb-4">
                Nadhila Septyasa Putri Rahmawati
              </h4>
              <div class="table-responsive">
                <table
                  class="table table-borderless align-middle mb-0 text-center">
                  <tbody>
                    <tr>
                      <th scope="row" class="text-end" style="width: 40%">
                        NIM
                      </th>
                      <td class="text-start">A11.2025.16454</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-end">Program Studi</th>
                      <td class="text-start">Teknik Informatika</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-end">Email</th>
                      <td class="text-start">111202516454@mhs.dinus.ac.id</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-end">Telepon</th>
                      <td class="text-start">+6295 42123 7500</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-end">Alamat</th>
                      <td class="text-start">Semarang, Jawa Tengah</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="py-4 mt-auto">
    <div class="container text-center">
      <div class="footer-icons mb-2">
        <a href="https://www.instagram.com/nadhilsprr" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://twitter.com/udinusofficial" target="_blank"><i class="fa-brands fa-twitter"></i></a>
        <a href="https://wa.me/+62895421237500" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
      <p class="text-muted mb-0 fw-bold">Nadhila Septyasa P. R. &copy; 2026</p>
    </div>
  </footer>

  <button
    id="scrollTopBtn"
    class="btn btn-danger rounded-circle"
    title="Kembali ke atas">
    <i class="fa-solid fa-arrow-up"></i>
  </button>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script type="text/javascript">
    function tampilWaktu() {
      const waktu = new Date();
      const bulan = waktu.getMonth() + 1;

      document.getElementById("tanggal").innerHTML =
        waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
      document.getElementById("jam").innerHTML =
        waktu.getHours() +
        ":" +
        waktu.getMinutes() +
        ":" +
        waktu.getSeconds();
    }
    setInterval(tampilWaktu, 1000);
    tampilWaktu();

    const scrollTopBtn = document.getElementById("scrollTopBtn");

    window.addEventListener("scroll", function() {
      if (window.scrollY > 200) {
        scrollTopBtn.style.display = "flex";
      } else {
        scrollTopBtn.style.display = "none";
      }
    });

    scrollTopBtn.addEventListener("click", function() {
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });

    const darkBtn = document.getElementById("darkBtn");
    const lightBtn = document.getElementById("lightBtn");
    const greenSections = document.querySelectorAll(".bg-nature");
    const allCards = document.querySelectorAll(".card");
    const allCardFooters = document.querySelectorAll(".card-footer");

    darkBtn.onclick = function() {
      document.body.classList.add("bg-dark", "text-white");

      for (let i = 0; i < greenSections.length; i++) {
        greenSections[i].classList.remove("bg-nature");
        greenSections[i].classList.add("bg-secondary", "text-white");
      }

      for (let i = 0; i < allCards.length; i++) {
        allCards[i].classList.add("bg-card-dark", "text-white");
      }

      for (let i = 0; i < allCardFooters.length; i++) {
        allCardFooters[i].classList.remove("bg-white");
        allCardFooters[i].classList.add("bg-card-dark", "text-white");
      }
    };

    lightBtn.onclick = function() {
      document.body.classList.remove("bg-dark", "text-white");

      for (let i = 0; i < greenSections.length; i++) {
        greenSections[i].classList.remove("bg-secondary", "text-white");
        greenSections[i].classList.add("bg-nature");
      }

      for (let i = 0; i < allCards.length; i++) {
        allCards[i].classList.remove("bg-card-dark", "text-white");
      }

      for (let i = 0; i < allCardFooters.length; i++) {
        allCardFooters[i].classList.remove("bg-card-dark", "text-white");
        allCardFooters[i].classList.add("bg-white");
      }
    };
  </script>
</body>

</html>