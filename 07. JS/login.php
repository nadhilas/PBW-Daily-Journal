<?php
$username = "nadhila";
$password = "16454";

$hasil_login = "";
$alert_class = "";
$input_user = "";
$input_pass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_user = $_POST['user'];
    $input_pass = $_POST['pass'];

    if ($input_user == $username && $input_pass == $password) {
        $hasil_login = "Username dan Password Benar";
        $alert_class = "alert-success";
    } else {
        $hasil_login = "Username dan Password Salah";
        $alert_class = "alert-danger";
    }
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

          <?php if ($_SERVER["REQUEST_METHOD"] == "POST") : ?>
            <div class="alert <?= $alert_class; ?> text-center shadow-sm mt-4 rounded-4" role="alert">
              <p class="mb-1">user : <?= htmlspecialchars($input_user); ?></p>
              <p class="mb-1">pass : <?= htmlspecialchars($input_pass); ?></p>
              <strong><?= $hasil_login; ?></strong>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>