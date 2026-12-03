<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userInput = $_POST['user'];
    $passInput = $_POST['pass'];

    $username = $userInput;
    $password = md5($passInput); //menggunakan fungsi enkripsi md5 supaya sama dengan password yang tersimpan di database

    //prepared statement
    $stmt = $conn->prepare("SELECT * 
                            FROM user 
                            WHERE username=? AND password=?");

    //parameter binding 
    $stmt->bind_param("ss", $username, $password); //username string dan password string

    //database executes the statement
    $stmt->execute();

    //menampung hasil eksekusi
    $hasil = $stmt->get_result();

    //mengambil baris dari hasil sebagai array asosiatif
    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    //check apakah ada baris hasil data user yang cocok
    if (!empty($row)) {
        //jika data ada (berhasil), simpan data username ke dalam session
        $_SESSION['username'] = $row['username'];

        //alihkan ke halaman admin
        header("location:admin.php");
        exit;
    } else {
        //jika data tidak ada (gagal), tetap di halaman login
        header("location:login.php");
        exit;
    }

    //menutup koneksi database
    $stmt->close();
    $conn->close();
}
?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Jelajah Gunung</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap"
      rel="stylesheet"
    />

    <style>
      body {
        font-family: "Poppins", sans-serif;
        background-color: #e8f5e9;
        color: #333;
      }

      .login-card {
        border-radius: 20px;
      }

      .btn-nature {
        background-color: #2e7d32;
        color: #ffffff;
        font-weight: 600;
      }

      .btn-nature:hover {
        background-color: #1b5e20;
        color: #ffffff;
      }
    </style>
  </head>
  <body>
    <div class="container mt-5 pt-4">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 col-lg-5 m-auto">
          <div class="card border-0 shadow login-card">
            <div class="card-body p-4 p-md-5">
              <div class="text-center mb-3">
                <i class="fa-solid fa-circle-user display-4 text-success"></i>
                <h5 class="fw-bold mt-2 mb-0">Jelajah Gunung</h5>
                <hr />
              </div>

              <form action="" method="post">
                <input
                  type="text"
                  name="user"
                  class="form-control my-3 py-2 rounded-3"
                  placeholder="Username"
                  required
                />
                <input
                  type="password"
                  name="pass"
                  class="form-control my-3 py-2 rounded-3"
                  placeholder="Password"
                  required
                />
                <div class="text-center my-3 d-grid">
                  <button type="submit" class="btn btn-nature rounded-3 py-2">
                    Login
                  </button>
                </div>
              </form>

              <div class="text-center mt-3">
                <a href="index.html" class="text-decoration-none text-muted small">
                  <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>