<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta
      name="description"
      content="Jurnal Santai Mahasiswa Teknik Informatika — cerita minggu ini ala anak TI."
    />
    <title>Jurnal Santai Mahasiswa TI</title>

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

    <style>
      html {
        scroll-behavior: smooth;
        scroll-padding-top: 72px;
      }

      .card-img-top {
        height: 220px;
        object-fit: cover;
      }

      .carousel-item img {
        height: clamp(280px, 55vw, 620px);
        object-fit: cover;
      }

      .schedule-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
      }

      .schedule-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.12) !important;
      }

      .schedule-card .card-header {
        color: #fff;
        font-weight: 600;
        letter-spacing: 0.02em;
      }

      .schedule-card.is-today {
        outline: 3px solid #ffc107;
        outline-offset: 2px;
      }

      .profile-photo {
        width: 220px;
        height: 220px;
        object-fit: cover;
        border: 6px solid #fff;
      }

      /* Scroll to Top Button */
      #btn-back-to-top {
        position: fixed;
        bottom: 25px;
        right: 25px;
        display: none;
        width: 45px;
        height: 45px;
        z-index: 1050;
        cursor: pointer;
        border: none;
        outline: none;
        padding: 0;
        text-align: center;
        transition: opacity 0.3s ease, transform 0.2s ease;
      }

      #btn-back-to-top:hover {
        transform: scale(1.1);
      }

      /* Smooth transitions for theme switching */
      section, footer, .card, .list-group-item {
        transition: background-color 0.3s ease, color 0.3s ease;
      }

      .text-white .text-body-secondary,
      .bg-dark .text-body-secondary,
      .bg-secondary .text-body-secondary {
        color: rgba(255, 255, 255, 0.75) !important;
      }

      @media (prefers-reduced-motion: reduce) {
        html {
          scroll-behavior: auto;
        }

        .schedule-card {
          transition: none;
        }

        .schedule-card:hover {
          transform: none;
        }
      }
    </style>
  </head>

  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#hero">
          <i class="bi bi-journal-richtext me-2 text-danger" aria-hidden="true"></i>Jurnalku
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Buka navigasi"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#hero">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Jurnal</a>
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
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>
          <div class="d-flex gap-2 ms-lg-3 my-2 my-lg-0">
            <button
              type="button"
              class="btn btn-dark"
              id="dark"
              title="Dark Mode"
              aria-label="Mode Gelap"
            >
              <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button
              type="button"
              class="btn btn-danger"
              id="light"
              title="Light Mode"
              aria-label="Mode Terang"
            >
              <i class="bi bi-sun-fill"></i>
            </button>
          </div>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <main>
      <!-- hero begin -->
      <section id="hero" class="bg-danger-subtle text-center text-sm-start p-5">
        <div class="container">
          <div class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-center gap-5">
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRljYfjLlTyJQ6Wi5_osHGnwe3YyNeCd_f2zLa4BTEx4w&s=10"
              class="img-fluid rounded-4 shadow mb-4 mb-sm-0"
              width="300"
              height="300"
              alt="Foto diri mahasiswa"
            />
            <div>
              <p class="text-danger fw-semibold text-uppercase mb-2">Catatan Harian Nadine</p>
              <h1 class="fw-bold display-4">Jurnal Santai Mahasiswa Teknik Informatika</h1>
              <h4 class="lead display-6 fs-4 mt-3">
                Cerita minggu ini ala anak TI: eksperimen desain di Figma, eksplorasi kode, berburu inspirasi visual, dan menikmati kopi hangat di sela-sela kesibukan kuliah.
              </h4>
              <div class="mt-3 fw-semibold" id="waktu">
                <span id="tanggal"></span> <span id="jam"></span>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- hero end -->

      <!-- article begin -->
      <section id="article" class="text-center p-5">
        <div class="container">
          <h1 class="fw-bold display-4 pb-3">Jurnal</h1>
          <p class="text-body-secondary mb-5">
            Catatan harian, masing-masing dengan suasana dan cerita yang berbeda.
          </p>

          <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <?php
            //baca data article dari database, yang terbaru di urutan pertama
            $sql = "SELECT * FROM article ORDER BY tanggal DESC";
            $hasil = $conn->query($sql);

            //ulangi satu card untuk setiap baris data article
            while ($row = $hasil->fetch_assoc()) {
            ?>
            <!-- col begin -->
            <div class="col">
              <article class="card h-100 shadow-sm border-0">
                <?php if (!empty($row['gambar'])) { //gambar boleh kosong ?>
                <img
                  src="img/<?= htmlspecialchars($row['gambar']) ?>"
                  class="card-img-top"
                  alt="<?= htmlspecialchars($row['judul']) ?>"
                />
                <?php } ?>
                <div class="card-body">
                  <h5 class="card-title fw-bold"><?= htmlspecialchars($row['judul']) ?></h5>
                  <p class="card-text">
                    <?= htmlspecialchars($row['isi']) ?>
                  </p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                  <small class="text-body-secondary"><?= htmlspecialchars($row['tanggal']) ?></small>
                </div>
              </article>
            </div>
            <!-- col end -->
            <?php
            }
            ?>
          </div>
        </div>
      </section>
      <!-- article end -->

      <!-- gallery begin -->
      <section id="gallery" class="bg-danger-subtle text-center p-5">
        <div class="container">
          <h1 class="fw-bold display-4 pb-3">Gallery</h1>
          <p class="text-body-secondary mb-5">Potongan momen dan suasana dari minggu ini.</p>

          <div id="journalCarousel" class="carousel slide shadow rounded-4 overflow-hidden">
            <div class="carousel-indicators">
              <button
                type="button"
                data-bs-target="#journalCarousel"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
                aria-label="Slide 1"
              ></button>
              <button
                type="button"
                data-bs-target="#journalCarousel"
                data-bs-slide-to="1"
                aria-label="Slide 2"
              ></button>
              <button
                type="button"
                data-bs-target="#journalCarousel"
                data-bs-slide-to="2"
                aria-label="Slide 3"
              ></button>
              <button
                type="button"
                data-bs-target="#journalCarousel"
                data-bs-slide-to="3"
                aria-label="Slide 4"
              ></button>
              <button
                type="button"
                data-bs-target="#journalCarousel"
                data-bs-slide-to="4"
                aria-label="Slide 5"
              ></button>
            </div>

            <div class="carousel-inner">
              <div class="carousel-item active">
                <img
                  src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBwGoT6XIw61GQnykF92u5U1qwcCYTHZ1HkjqceqDH2g&s=10"
                  class="d-block w-100"
                  alt="Suasana kerja desain"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcToc7s21oFrgyrfW0iiu-GMovEdE2a0tOvc1GnyTxyGFw&s=10"
                  class="d-block w-100"
                  alt="Suasana malam saat mengerjakan kode"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTwUrwBMP482_Z7u9UUJVUQ7L5S-QJj4DyCO25ydwTryg&s=10"
                  class="d-block w-100"
                  alt="Diskusi kelompok tugas"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="https://images.squarespace-cdn.com/content/v1/62460a56418af8236d4f3fee/1656455210801-UIGUB9WRAVNQHYD0KI7F/Design+Project+Plan.png"
                  class="d-block w-100"
                  alt="Pratinjau desain responsif di layar ponsel"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRu9jXneRUVD8NLpxYbeC9NR-dtaJsmCySnc5v_tbiUDw&s=10"
                  class="d-block w-100"
                  alt="Secangkir kopi hangat"
                />
              </div>
            </div>

            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#journalCarousel"
              data-bs-slide="prev"
            >
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Sebelumnya</span>
            </button>
            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#journalCarousel"
              data-bs-slide="next"
            >
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Berikutnya</span>
            </button>
          </div>
        </div>
      </section>
      <!-- gallery end -->

      <!-- schedule begin -->
      <section id="schedule" class="text-center p-5">
        <div class="container">
          <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah &amp; Kegiatan</h1>
          <p class="text-body-secondary mb-5">Jadwal kuliah per hari beserta jam dan ruangnya.</p>

          <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
            <div class="col" data-day="1">
              <div class="card schedule-card h-100 shadow-sm border-0">
                <div class="card-header bg-primary border-0 py-3 d-flex justify-content-between align-items-center">
                  <span>Senin</span>
                  <span class="today-badge badge bg-light text-dark d-none">Hari ini</span>
                </div>
                <ul class="list-group list-group-flush text-start">
                  <li class="list-group-item">
                    <strong>Algoritma &amp; Struktur Data</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>09:00 – 10:30 · <i class="bi bi-geo-alt me-1"></i>Ruang D.3.1</small>
                  </li>
                  <li class="list-group-item">
                    <strong>Basis Data</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>13:00 – 14:40 · <i class="bi bi-geo-alt me-1"></i>Ruang H.3.4</small>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col" data-day="2">
              <div class="card schedule-card h-100 shadow-sm border-0">
                <div class="card-header bg-success border-0 py-3 d-flex justify-content-between align-items-center">
                  <span>Selasa</span> 
                  <span class="today-badge badge bg-light text-dark d-none">Hari ini</span>
                </div>
                <ul class="list-group list-group-flush text-start">
                  <li class="list-group-item">
                    <strong>Pemrograman Berbasis Web</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>08:00 – 09:30 · <i class="bi bi-geo-alt me-1"></i>Ruang D.3.J</small>
                  </li>
                  <li class="list-group-item">
                    <strong>Rekayasa Perangkat Lunak</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>10:00 – 11:30 · <i class="bi bi-geo-alt me-1"></i>Ruang D.3.A</small>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col" data-day="3">
              <div class="card schedule-card h-100 shadow-sm border-0">
                <div class="card-header bg-danger border-0 py-3 d-flex justify-content-between align-items-center">
                  <span>Rabu</span>
                  <span class="today-badge badge bg-light text-dark d-none">Hari ini</span>
                </div>
                <ul class="list-group list-group-flush text-start">
                  <li class="list-group-item">
                    <strong>Pemrograman Berorientasi Objek</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>10:00 – 12:00 · <i class="bi bi-geo-alt me-1"></i>Ruang D.3.A</small>
                  </li>
                  <li class="list-group-item">
                    <strong>Jaringan Komputer</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>13:00 – 14:30 · <i class="bi bi-geo-alt me-1"></i>Ruang D.3.M</small>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col" data-day="4">
              <div class="card schedule-card h-100 shadow-sm border-0">
                <div class="card-header bg-warning text-dark border-0 py-3 d-flex justify-content-between align-items-center">
                  <span>Kamis</span>
                  <span class="today-badge badge bg-light text-dark d-none">Hari ini</span>
                </div>
                <ul class="list-group list-group-flush text-start">
                  <li class="list-group-item">
                    <strong>Struktur Data (C++)</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>08:00 – 10:00 · <i class="bi bi-geo-alt me-1"></i>Ruang D.3.N</small>
                  </li>
                  <li class="list-group-item">
                    <strong>Praktikum Basis Data</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>13:00 – 15:00 · <i class="bi bi-geo-alt me-1"></i>Lab Komputer</small>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col" data-day="5">
              <div class="card schedule-card h-100 shadow-sm border-0">
                <div class="card-header bg-info text-dark border-0 py-3 d-flex justify-content-between align-items-center">
                  <span>Jumat</span>
                  <span class="today-badge badge bg-light text-dark d-none">Hari ini</span>
                </div>
                <ul class="list-group list-group-flush text-start">
                  <li class="list-group-item">
                    <strong>Kecerdasan Buatan</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>08:00 – 09:30 · <i class="bi bi-geo-alt me-1"></i>Ruang D.2.5</small>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col" data-day="6">
              <div class="card schedule-card h-100 shadow-sm border-0">
                <div class="card-header bg-secondary border-0 py-3 d-flex justify-content-between align-items-center">
                  <span>Sabtu</span>
                  <span class="today-badge badge bg-light text-dark d-none">Hari ini</span>
                </div>
                <ul class="list-group list-group-flush text-start">
                  <li class="list-group-item">
                    <strong>Bimbingan Proyek Akhir</strong><br />
                    <small class="text-body-secondary"><i class="bi bi-clock me-1"></i>09:00 – 11:00 · <i class="bi bi-geo-alt me-1"></i>Online</small>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col" data-day="0">
              <div class="card schedule-card h-100 shadow-sm border-0">
                <div class="card-header bg-dark border-0 py-3 d-flex justify-content-between align-items-center">
                  <span>Minggu</span>
                  <span class="today-badge badge bg-light text-dark d-none">Hari ini</span>
                </div>
                <div class="card-body text-body-secondary">
                  <i class="bi bi-moon-stars me-1"></i>Tidak ada jadwal
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- schedule end -->

           <!-- profile begin -->
      <section id="profile" class="bg-danger-subtle text-center p-5">
        <div class="container">
          <h1 class="fw-bold display-4 pb-3">Profil Mahasiswa</h1>
          <p class="text-body-secondary mb-5">Data diri saya sebagai mahasiswa Teknik Informatika.</p>

          <div class="row align-items-center g-4 justify-content-center">
            <div class="col-md-4 text-center">
              <img
                src="./fotomahasiswa.jpeg"
                class="rounded-circle profile-photo shadow"
                alt="Foto profil mahasiswa"
              />
            </div>

            <div class="col-md-6">
              <div class="card border-0 shadow-sm">
                <div class="card-header bg-danger text-white fw-bold text-center py-3 border-0">
                  Data Diri Mahasiswa
                </div>
                <div class="card-body p-4">
                  <div class="row py-2">
                    <div class="col-5 fw-bold text-start">Nama</div>
                    <div class="col-7 text-start">Nadine Berliana Haty Imany</div>
                  </div>
                  <div class="row py-2">
                    <div class="col-5 fw-bold text-start">NIM</div>
                    <div class="col-7 text-start">A11.2024.16285</div>
                  </div>
                  <div class="row py-2">
                    <div class="col-5 fw-bold text-start">Program Studi</div>
                    <div class="col-7 text-start">Teknik Informatika</div>
                  </div>
                  <div class="row py-2">
                    <div class="col-5 fw-bold text-start">Email</div>
                    <div class="col-7 text-start">111202516285@mhs.dinus.ac.id</div>
                  </div>
                  <div class="row py-2">
                    <div class="col-5 fw-bold text-start">Telepon</div>
                    <div class="col-7 text-start">+62 822 5622 4705</div>
                  </div>
                  <div class="row py-2">
                    <div class="col-5 fw-bold text-start">Alamat</div>
                    <div class="col-7 text-start">Jl. Imam Bonjol No. 207, Semarang</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- profile end -->
    </main>

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div class="mb-3">
        <a href="#" aria-label="Instagram">
          <i class="bi bi-instagram h2 p-2 text-dark"></i>
        </a>
        <a href="#" aria-label="Twitter">
          <i class="bi bi-twitter h2 p-2 text-dark"></i>
        </a>
        <a href="#" aria-label="WhatsApp">
          <i class="bi bi-whatsapp h2 p-2 text-dark"></i>
        </a>
      </div>
      <div>Jurnalku &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- scroll to top begin -->
    <button
      type="button"
      class="btn btn-danger rounded-circle shadow"
      id="btn-back-to-top"
      aria-label="Scroll to top"
      title="Kembali ke atas"
    >
      <i class="bi bi-arrow-up fs-5"></i>
    </button>
    <!-- scroll to top end -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script>
      // 1. TANGGAL DAN JAM (Real-time Clock)
      function tampilWaktu() {
        const waktu = new Date();
        const tanggal =
          waktu.getDate() + "/" + (waktu.getMonth() + 1) + "/" + waktu.getFullYear();
        const jam =
          waktu.getHours() + ":" + waktu.getMinutes() + ":" + waktu.getSeconds();

        const elTanggal = document.getElementById("tanggal");
        const elJam = document.getElementById("jam");

        if (elTanggal) elTanggal.innerHTML = tanggal;
        if (elJam) elJam.innerHTML = jam;
      }
      setInterval(tampilWaktu, 1000);
      tampilWaktu();

      // 2. SCROLL TO TOP
      const backToTopBtn = document.getElementById("btn-back-to-top");

      function scrollFunction() {
        if (
          document.body.scrollTop > 100 ||
          document.documentElement.scrollTop > 100
        ) {
          if (backToTopBtn) backToTopBtn.style.display = "block";
        } else {
          if (backToTopBtn) backToTopBtn.style.display = "none";
        }
      }

      function scrollToTop() {
        window.scrollTo({
          top: 0,
          behavior: "smooth",
        });
      }

      window.addEventListener("scroll", scrollFunction);
      if (backToTopBtn) {
        backToTopBtn.addEventListener("click", scrollToTop);
      }

      // 3. THEME SWITCHER (Dark & Light)
      const darkBtn = document.getElementById("dark");
      const lightBtn = document.getElementById("light");

      function setDarkMode() {
        // Hero
        const hero = document.getElementById("hero");
        if (hero) {
          hero.classList.remove("bg-danger-subtle");
          hero.classList.add("bg-secondary", "text-white");
        }

        // Article
        const article = document.getElementById("article");
        if (article) {
          article.classList.add("bg-dark", "text-white");
          const articleCards = article.getElementsByClassName("card");
          for (let i = 0; i < articleCards.length; i++) {
            articleCards[i].classList.add("bg-secondary", "text-white");
          }
        }

        // Gallery
        const gallery = document.getElementById("gallery");
        if (gallery) {
          gallery.classList.remove("bg-danger-subtle");
          gallery.classList.add("bg-secondary", "text-white");
        }

        // Schedule
        const schedule = document.getElementById("schedule");
        if (schedule) {
          schedule.classList.add("bg-dark", "text-white");
          const scheduleCards = schedule.getElementsByClassName("card");
          for (let i = 0; i < scheduleCards.length; i++) {
            scheduleCards[i].classList.add("bg-secondary", "text-white");
          }
          const scheduleItems = schedule.getElementsByClassName("list-group-item");
          for (let i = 0; i < scheduleItems.length; i++) {
            scheduleItems[i].classList.add(
              "bg-secondary",
              "text-white",
              "border-secondary"
            );
          }
        }

        // Profile
        const profile = document.getElementById("profile");
        if (profile) {
          profile.classList.remove("bg-danger-subtle");
          profile.classList.add("bg-secondary", "text-white");
          const profileCards = profile.getElementsByClassName("card");
          for (let i = 0; i < profileCards.length; i++) {
            profileCards[i].classList.add("bg-dark", "text-white");
          }
        }

        // Footer
        const footer = document.querySelector("footer");
        if (footer) {
          footer.classList.add("bg-dark", "text-white");
          const footerIcons = footer.getElementsByTagName("i");
          for (let i = 0; i < footerIcons.length; i++) {
            footerIcons[i].classList.remove("text-dark");
            footerIcons[i].classList.add("text-white");
          }
        }

        localStorage.setItem("theme", "dark");
      }

      function setLightMode() {
        // Hero
        const hero = document.getElementById("hero");
        if (hero) {
          hero.classList.remove("bg-secondary", "text-white");
          hero.classList.add("bg-danger-subtle");
        }

        // Article
        const article = document.getElementById("article");
        if (article) {
          article.classList.remove("bg-dark", "text-white");
          const articleCards = article.getElementsByClassName("card");
          for (let i = 0; i < articleCards.length; i++) {
            articleCards[i].classList.remove("bg-secondary", "text-white");
          }
        }

        // Gallery
        const gallery = document.getElementById("gallery");
        if (gallery) {
          gallery.classList.remove("bg-secondary", "text-white");
          gallery.classList.add("bg-danger-subtle");
        }

        // Schedule
        const schedule = document.getElementById("schedule");
        if (schedule) {
          schedule.classList.remove("bg-dark", "text-white");
          const scheduleCards = schedule.getElementsByClassName("card");
          for (let i = 0; i < scheduleCards.length; i++) {
            scheduleCards[i].classList.remove("bg-secondary", "text-white");
          }
          const scheduleItems = schedule.getElementsByClassName("list-group-item");
          for (let i = 0; i < scheduleItems.length; i++) {
            scheduleItems[i].classList.remove(
              "bg-secondary",
              "text-white",
              "border-secondary"
            );
          }
        }

        // Profile
        const profile = document.getElementById("profile");
        if (profile) {
          profile.classList.remove("bg-secondary", "text-white");
          profile.classList.add("bg-danger-subtle");
          const profileCards = profile.getElementsByClassName("card");
          for (let i = 0; i < profileCards.length; i++) {
            profileCards[i].classList.remove("bg-dark", "text-white");
          }
        }

        // Footer
        const footer = document.querySelector("footer");
        if (footer) {
          footer.classList.remove("bg-dark", "text-white");
          const footerIcons = footer.getElementsByTagName("i");
          for (let i = 0; i < footerIcons.length; i++) {
            footerIcons[i].classList.remove("text-white");
            footerIcons[i].classList.add("text-dark");
          }
        }

        localStorage.setItem("theme", "light");
      }

      if (darkBtn) {
        darkBtn.onclick = setDarkMode;
      }
      if (lightBtn) {
        lightBtn.onclick = setLightMode;
      }

      // Check saved theme or default to light
      const savedTheme = localStorage.getItem("theme");
      if (savedTheme === "dark") {
        setDarkMode();
      }

      // Global functions & element aliases for compatibility
      window.scrollToTop = scrollToTop;
      window.setDarkMode = setDarkMode;
      window.setLightMode = setLightMode;
      const _origGetElementById = document.getElementById.bind(document);
      document.getElementById = function (id) {
        if (id === "scrollTopBtn" || id === "back-to-top") {
          return _origGetElementById("btn-back-to-top") || _origGetElementById(id);
        }
        if (id === "btn-dark") {
          return _origGetElementById("dark") || _origGetElementById(id);
        }
        if (id === "btn-light") {
          return _origGetElementById("light") || _origGetElementById(id);
        }
        return _origGetElementById(id);
      };

      // Tandai jadwal hari ini (0 = Minggu, 1 = Senin, dst.)
      const today = new Date().getDay();
      document.querySelectorAll('[data-day]').forEach((col) => {
        if (Number(col.dataset.day) === today) {
          col.querySelector('.schedule-card').classList.add('is-today');
          col.querySelector('.today-badge').classList.remove('d-none');
        }
      });
    </script>
  </body>
</html>