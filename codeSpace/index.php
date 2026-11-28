<?php
$conn = mysqli_connect("localhost", "root", "", "code_space");
include "fun.php";
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CodeSpace</title>
  <!-- FavIcon -->
  <link rel="shortcut icon" href="../img/logocs.png" type="image/x-icon">
  <!-- Bootstrap CSS -->
  <link
    rel="stylesheet"
    href="../lib/bootstrap-5.3.8-dist/bootstrap-5.3.8-dist/css/bootstrap.min.css" />
  <!-- Bootstrap Icon -->
  <link
    rel="stylesheet"
    href="../lib/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.min.css" />
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="../lib/DataTables/datatables.min.css" />
</head>

<body>
  <!-- Navbar Start -->
  <?php
  include 'cmp/navbar.html';
  ?>
  <!-- Navbar End -->

  <!-- Hero Start -->
  <div class="bg-dark px-4 py-5 text-center d-flex justify-content-center align-items-center" style="
  background: linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)), url(../img/hero.jpg) center/cover no-repeat;
  min-height: 60vh;
  ">
    <div class="py-5">
      <h1 class="display-5 fw-bold text-info">CodeSpace</h1>
      <div class="col-lg-6 mx-auto">
        <p class="fs-5 mb-4 text-white lead">
          "Lorem ipsum, dolor sit amet consectetur adipisicing elit. Dolores repudiandae ratione ullam animi harum, dolorum tempore? Hic deleniti minus ipsa?"
        </p>
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
          <a
            href="kursus.php"
            class="btn btn-info  px-4 me-sm-3 fw-bold">
            Lihat Kursus
          </a>
          <a href="testimoni.php" class="btn btn-outline-info fw-bold  px-4">
            Lihat Testimoni
          </a>
        </div>
      </div>
    </div>
  </div>
  <!-- Hero End -->

  <!-- Profil Start -->
  <div class="container col-xxl-8 px-4 py-5">
    <div class="row  align-items-center g-5 py-5">
      <div class="col-10 col-sm-8 col-lg-6">
        <img
          src="../img/hero.jpg"
          class="d-block mx-lg-auto img-fluid"
          alt="Bootstrap Themes"
          width="700"
          height="500"
          loading="lazy" />
      </div>
      <div class="col-lg-6">
        <h1 class=" fw-bold text-body-emphasis lh-1 mb-3">
          Apa Itu CodeSpace?
        </h1>
        <p class="lead">
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi ipsa illo rem vel voluptate earum pariatur temporibus? Consequuntur, aliquid dolore adipisci eius architecto veritatis tenetur est, ex, sed dignissimos quam.
        </p>
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
          <!-- <button type="button"  class="btn btn-primary btn-lg px-4 me-md-2">
                Primary
              </button> -->
          <a
            href="profil.php"
            class="btn btn-outline-info  px-4">
            Lihat Profil <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
  <!-- Profil End -->

  <!-- kursus Start -->
  <div class="container py-5">
    <div class="card p-4 shadow-lg rounded border-0">
      <div class="text-center mb-1">
        <h2>Kursus Terlaris</h2>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi, dicta.</p>
      </div>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4  justify-content-center">
        <div class="col">
          <div class="card border-info rounded-3 shadow-sm">
            <div class="card-body">
              <h2 class="my-0 fw-normal text-info">JavaScript</h2>
              <h1 class="card-title pricing-card-title">
                $15<small class="text-body-secondary fw-light">/Selamanya</small>
              </h1>
              <ul class="list-unstyled mt-3 mb-4">
                <li><i class="bi bi-clock-history text-info"></i> Durasi : Seumur Hidup</li>
                <li><i class="bi bi-journal-code text-info"></i> Materi : Dasar - Lanjutan</li>
                <li><i class="bi bi-bar-chart text-info"></i> Level : Pemula - Mahir</li>
              </ul>
              <button
                type="button"
                class="w-100 fw-bold btn btn-outline-info">
                Beli Kursus
              </button>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card border-info rounded-3 shadow-sm">
            <div class="card-body">
              <h2 class="my-0 fw-normal text-info">JavaScript</h2>
              <h1 class="card-title pricing-card-title">
                $15<small class="text-body-secondary fw-light">/Selamanya</small>
              </h1>
              <ul class="list-unstyled mt-3 mb-4">
                <li><i class="bi bi-clock-history text-info"></i> Durasi : Seumur Hidup</li>
                <li><i class="bi bi-journal-code text-info"></i> Materi : Dasar - Lanjutan</li>
                <li><i class="bi bi-bar-chart text-info"></i> Level : Pemula - Mahir</li>
              </ul>
              <button
                type="button"
                class="w-100 fw-bold btn btn-outline-info">
                Beli Kursus
              </button>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card border-info rounded-3 shadow-sm">
            <div class="card-body">
              <h2 class="my-0 fw-normal text-info">JavaScript</h2>
              <h1 class="card-title pricing-card-title">
                $15<small class="text-body-secondary fw-light">/Selamanya</small>
              </h1>
              <ul class="list-unstyled mt-3 mb-4">
                <li><i class="bi bi-clock-history text-info"></i> Durasi : Seumur Hidup</li>
                <li><i class="bi bi-journal-code text-info"></i> Materi : Dasar - Lanjutan</li>
                <li><i class="bi bi-bar-chart text-info"></i> Level : Pemula - Mahir</li>
              </ul>
              <button
                type="button"
                class="w-100 fw-bold btn btn-outline-info">
                Beli Kursus
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <a href="kursus.php" class="btn fs-4 p-0 btn-sm text-info">Kursus Lainnya <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <!-- kursus End -->

  <!-- Galeri Start -->
  <div class="container py-5">
    <div class="card p-4 shadow-lg rounded border-0">
      <div class="text-center mb-1">
        <h2>Geleri Terbaru</h2>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi, dicta.</p>
      </div>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4  justify-content-center">
        <div class="col">
          <div class="card shadow-sm h-100">
            <img src="../img/hero.jpg" style="height: 225px;" alt="">
            <div class="card-body">
              <p class="card-text lead">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Incidunt, numquam!
              </p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm h-100">
            <img src="../img/hero.jpg" style="height: 225px;" alt="">
            <div class="card-body">
              <p class="card-text lead">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Incidunt, numquam!
              </p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card shadow-sm h-100">
            <img src="../img/hero.jpg" style="height: 225px;" alt="">
            <div class="card-body">
              <p class="card-text lead">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Incidunt, numquam!
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <a href="galeri.php" class="btn fs-4 p-0 btn-sm text-info">Lihat Galeri <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <!-- Galeri End -->

  <!-- Testimoni Start -->
  <div class="container py-5">
    <div class="card p-4 shadow-lg rounded border-0">
      <div class="text-center mb-1">
        <h2>Testimoni Terbaru</h2>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi, dicta.</p>
      </div>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4  justify-content-center">
        <?php
        $tampil1 = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY id DESC LIMIT 3");
        while ($row = mysqli_fetch_array($tampil1)):
        ?>
          <div class="col">
            <div class="card border-light shadow-lg h-100">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <i class="bi bi-person fs-2 me-2"></i>
                  <h5> <?= $row['nama'] ?></h5>
                </div>
                <p>"<?= $row['pesan'] ?>"</p>

              </div>
              <div class="d-flex justify-content-end p-3">
                <small class="bottom-0"><?= $row['waktu'] ?></small>
              </div>
            </div>
          </div>
        <?php
        endwhile;
        ?>
      </div>
      <div class="text-center mt-4">
        <a href="testimoni.php" class="btn fs-4 p-0 btn-sm text-info">Lihat Testimoni <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <!-- Testimoni End -->

  <!-- Kontak Start -->
  <div class="container py-5">
    <div class="card p-4 shadow-lg rounded border-0">
      <div class="text-center mb-1">
        <h2>Kontak kami</h2>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi, dicta.</p>
      </div>
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <h3>Hubungi Kami</h3>
              <form action="" method="post">
                <div class="mb-2">
                  <label for="nama" class="form-label">Nama</label>
                  <input type="text" name="nama" class="form-control" required placeholder="Masukkan Nama Anda...">
                </div>
                <div class="mb-2">
                  <label for="email" class="form-label">Email / Nomor</label>
                  <input type="text" name="email" class="form-control" required placeholder="Masukkan Email / Nomor Anda...">
                </div>
                <div class="mb-2">
                  <label for="pesan" class="form-label">Pesan</label>
                  <textarea name="pesan" rows="3" id="" class="form-control" required placeholder="Masukkan Pesan Anda"></textarea>
                </div>
                <button class="btn btn-primary form-control fw-bold">Kirim</button>
              </form>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
              <h3 class="mb-3">Informasi Kontak</h3>
              <ul class="list-unstyled">
                <li class="d-flex align-items-center mb-2"><i class="bi bi-telephone me-2 mb-4 fs-6"></i>
                  <h6>Telepon <br> <small class="fs-6">0812-3456-7890</small></h6>
                </li>
                <li class="d-flex align-items-center mb-2"><i class="bi bi-geo-alt me-2 mb-4 fs-6"></i>
                  <h6>Alamat <br> <small class="fs-6">Jl.Brangsong</small></h6>
                </li>
                <li class="d-flex align-items-center mb-2"><i class="bi bi-envelope me-2 mb-4 fs-6"></i>
                  <h6>Email <br> <small class="fs-6">codes@email.com</small></h6>
                </li>
              </ul>
              <hr class="my-2">
              <div class="">
                <h5><i class="bi bi-clock-history"></i> Jam Pelayanan</h5>
                <ul class="list-unstyled">
                  <li class=" ">
                    <h6>Senin - Kamis <br> <small> 08.00 - 17.00</small></h6>
                  </li>
                  <li class=" ">
                    <h6>Jumat - Sabtu <br> <small> 09.00 - 15.00</small></h6>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <a href="kontak.php" class="btn fs-4 p-0 btn-sm text-info">Lihat Kontak <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <!-- Kontak End -->

  <!-- Footer Start -->
  <?php
  include 'cmp/footer.html';
  ?>
  <!-- Footer End -->

  <!-- Bootstrap JS -->
  <script src="../lib/bootstrap-5.3.8-dist/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
  <!-- DarkMode -->
  <script src="../lib/js/darkmode.js"></script>
  <!-- DataTables JS -->
  <script src="../lib/DataTables/datatables.min.js"></script>
  <script>
    const table = new DataTable("#myTable", {});
  </script>
</body>

</html>