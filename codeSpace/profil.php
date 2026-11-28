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
      <h1 class="text-body-emphasis">Profil CodeSpace</h1>
      <p class="lead">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Odit, ducimus vero obcaecati consequuntur quos sed quod omnis commodi minus atque?
      </p>
    </div>
  </div>
  <!-- Jumbotron End -->

  <!-- Profil Start -->
  <div class="container py-5">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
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
          Sejarah Singkat CodeCase
        </h1>
        <p class="lead">
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi ipsa illo rem vel voluptate earum pariatur temporibus? Consequuntur, aliquid dolore adipisci eius architecto veritatis tenetur est, ex, sed dignissimos quam.
        </p>
        <p class="lead">Lorem, ipsum dolor sit amet consectetur adipisicing elit. A, autem! Animi, consequatur. Excepturi hic exercitationem ex amet, fugiat eum numquam.</p>
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
          <!-- <button type="button"  class="btn btn-primary btn-lg px-4 me-md-2">
                Primary
              </button> -->
          <!-- <button
            type="button"
            class="btn btn-outline-info  px-4">
            Lihat Profil <i class="bi bi-arrow-right"></i>
          </button> -->
        </div>
      </div>
    </div>
  </div>
  <!-- Profil End -->

  <!-- Visi Misi Start -->
   <div class="container py-5">
    <div class="card p-4 shadow-lg border-0">
      <div class="text-center mb-2">
        <h2>Visi Misi</h2>
        <p class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perspiciatis, obcaecati?</p>
      </div>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card h-100 p-3 border-info shadow-lg">
            <h2><i class="bi bi-eye text-info"></i> Visi</h2>
            <p class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aspernatur, vitae tenetur repellat corporis sapiente quo aut eum! Illum ea aliquid a. Quia dignissimos provident ab aperiam? Unde assumenda commodi distinctio?</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card h-100 p-3 border-info shadow-lg">
            <h2><i class="bi bi-bullseye text-info"></i> Misi</h2>
            <ul>
              <li class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Libero, provident?</li>
              <li class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Libero, provident?</li>
              <li class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Libero, provident?</li>
              <li class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Libero, provident?</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
   </div>
  <!-- Visi Misi End -->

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