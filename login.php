<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Jurnalku</title>
    <link
      rel="icon"
      href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23f8d7da'/%3E%3Cpath d='M18 13h24a5 5 0 0 1 5 5v32H22a5 5 0 0 1-5-5V14a1 1 0 0 1 1-1Z' fill='%23fff' stroke='%23842029' stroke-width='3'/%3E%3Cpath d='M24 23h16M24 31h16M24 39h11' stroke='%23842029' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body class="bg-danger-subtle">
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="card border-0 shadow rounded-5">
            <div class="card-body">
              <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4"></i>
                <p>Jurnalku</p>
                <hr />
              </div>
              <form action="" method="post" id="loginForm">
                <input
                  type="text"
                  name="user"
                  id="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                />

                <input
                  type="password"
                  name="pass"
                  id="pass"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Password"
                />

                <div class="text-center my-3 d-grid">
                  <button class="btn btn-danger rounded-4">Login</button>
                </div>
              </form>

              <?php
              //set variable username dan password dummy
              $username = "admin";
              $password = "123456";

              //check apakah ada request dengan method POST yang dilakukan
              if ($_SERVER["REQUEST_METHOD"] == "POST") {
                  //tampilkan isi dari variable array POST menggunakan perulangan
                  foreach ($_POST as $key => $val) {
                      echo htmlspecialchars($key) . " : " . htmlspecialchars($val) . "<br>";
                  }

                  $user = $_POST['user'] ?? '';
                  $pass = $_POST['pass'] ?? '';

                  //check apakah username dan password yang di POST sama dengan data dummy
                  if ($user == $username AND $pass == $password) {
                      echo '<div class="alert alert-success mt-3 mb-0">Username dan Password Benar</div>';
                  } else {
                      echo '<div class="alert alert-danger mt-3 mb-0">Username dan Password Salah</div>';
                  }
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      document.getElementById("loginForm").addEventListener("submit", function (event) {
        const user = document.getElementById("user").value.trim();
        const pass = document.getElementById("pass").value.trim();

        // Cek username kosong
        if (user === "") {
          alert("Username tidak boleh kosong!");
          event.preventDefault(); // stop submit (stop kirim data dari form ke server)
          return;
        }

        // Cek password kosong
        if (pass === "") {
          alert("Password tidak boleh kosong!");
          event.preventDefault(); // stop submit (stop kirim data dari form ke server)
          return;
        }

        // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
      });
    </script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
