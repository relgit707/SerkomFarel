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

  <!-- Jumbotron Start -->
  <div class="container my-5">
    <div class="p-5 text-center bg-body-tertiary rounded-3">
      <h1 class="text-body-emphasis">Kontak CodeSpace</h1>
      <p class="lead">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Odit, ducimus vero obcaecati consequuntur quos sed quod omnis commodi minus atque?
      </p>
    </div>
  </div>
  <!-- Jumbotron End -->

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
                <li class="d-flex align-items-center mb-2"><i class="bi bi-telephone me-2 mb-4 fs-6"></i> <h6>Telepon <br> <small class="fs-6">0812-3456-7890</small></h6></li>
                <li class="d-flex align-items-center mb-2"><i class="bi bi-geo-alt me-2 mb-4 fs-6"></i> <h6>Alamat <br> <small class="fs-6">Jl.Brangsong</small></h6></li>
                <li class="d-flex align-items-center mb-2"><i class="bi bi-envelope me-2 mb-4 fs-6"></i> <h6>Email <br> <small class="fs-6">codes@email.com</small></h6></li>
              </ul>
              <hr class="my-2">
              <div class="">
                <h5><i class="bi bi-clock-history"></i> Jam Pelayanan</h5>
                <ul class="list-unstyled">
                <li class=" "> <h6>Senin - Kamis <br> <small> 08.00 - 17.00</small></h6></li>
                <li class=" "> <h6>Jumat - Sabtu <br> <small> 09.00 - 15.00</small></h6></li>
              </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        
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