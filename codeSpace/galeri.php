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
      <h1 class="text-body-emphasis">Galeri CodeSpace</h1>
      <p class="lead">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Odit, ducimus vero obcaecati consequuntur quos sed quod omnis commodi minus atque?
      </p>
    </div>
  </div>
  <!-- Jumbotron End -->

  <!-- Galeri Start -->
  <div class="container py-5">
    <div class="card p-4 shadow-lg rounded border-0">
      <div class="text-center mb-1">
        <h2>Geleri Kami</h2>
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

      </div>
    </div>
  </div>
  <!-- Galeri End -->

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