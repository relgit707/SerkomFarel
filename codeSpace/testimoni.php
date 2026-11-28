<?php
$conn = mysqli_connect("localhost", "root", "", "code_space");
include 'fun.php';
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

  <!-- Jumbotron Start -->
  <div class="container my-5">
    <div class="p-5 text-center bg-body-tertiary rounded-3">
      <h1 class="text-body-emphasis">Testimoni CodeSpace</h1>
      <p class="lead">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Odit, ducimus vero obcaecati consequuntur quos sed quod omnis commodi minus atque?
      </p>
    </div>
  </div>
  <!-- Jumbotron End -->

  <!-- Testimoni Start -->
  <div class="container py-5">
    <div class="card p-4 shadow-lg border-0 rounded">
      <div class="card-body">
        <button
          type="button"
          class="btn btn-primary mb-2"
          data-bs-toggle="modal"
          data-bs-target="#modalTambah">
          <i class="bi bi-plus"></i> Tambah Data
        </button>
        <table class="table table-striped table-hover align-middle" id="myTable">
          <thead>
            <tr>
              <th class="text-center" style="width: 5%;">No</th>
              <th style="width: 25%;">Nama</th>
              <th>Pesan</th>
              <th style="width: 15%;" class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            $tampil = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY id DESC");
            while ($data = mysqli_fetch_array($tampil)):
            ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td>
                  <span class="fs-5"><?= $data['nama'] ?> </span> <br>
                  <div class="d-flex justify-content-start">
                    <small class="small p-1 card border-info"><?= $data['status'] ?></small>
                  </div>
                </td>
                <td>
                  <div class="mb-2">
                    <p class="lead fs-6">"<?= $data['pesan'] ?>"</p>
                  </div>
                  <div class="d-flex justify-content-end">
                    <small class="small p-2 card  border-info"><?= $data['waktu'] ?></small>
                  </div>
                </td>
                <td class="text-center">
                  <button
                    type="button"
                    class="btn btn-warning"
                    data-bs-toggle="modal"
                    data-bs-target="#modalUbah<?= $no ?>">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button
                    type="button"
                    class="btn btn-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#modalHapus<?= $no ?>">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
              <!-- Modal Ubah Start -->
              <div
                class="modal fade"
                id="modalUbah<?= $no ?>"
                data-bs-backdrop="static"
                data-bs-keyboard="false"
                tabindex="-1"
                aria-labelledby="staticBackdropLiveLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="staticBackdropLiveLabel">
                        Modal Ubah
                      </h1>
                      <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    </div>
                    <form action="fun.php" method="post">
                      <input type="hidden" name="id" id="" value="<?= $data['id'] ?>">
                      <div class="modal-body">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Masukkan Nama Anda..." value="<?= $data['nama'] ?>">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="" class="form-select" required>
                          <option value="<?= $data['status'] ?>"><?= $data['status'] ?></option>
                          <option value="Tamu">Tamu</option>
                          <option value="Member">Member</option>
                          <option value="Mentor">Mentor</option>
                        </select>
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea name="pesan" id="" rows="3" class="form-control" required placeholder="Masukkan Pesan Anda..."><?= $data['pesan'] ?></textarea>
                      </div>
                      <div class="modal-footer">
                        <button
                          type="button"
                          class="btn btn-secondary"
                          data-bs-dismiss="modal">
                          Batal
                        </button>
                        <button type="submit" name="ubah" class="btn btn-warning">Ubah</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <!-- Modal Ubah End -->
              <!-- Modal Hapus Start -->
              <div
                class="modal fade"
                id="modalHapus<?= $no ?>"
                data-bs-backdrop="static"
                data-bs-keyboard="false"
                tabindex="-1"
                aria-labelledby="staticBackdropLiveLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="staticBackdropLiveLabel">
                        Modal Hapus
                      </h1>
                      <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    </div>
                    <form action="fun.php" method="post">
                       <input type="hidden" name="id" id="" value="<?= $data['id'] ?>">
                      <div class="modal-body">
                        <div class="text-center">
                          <h6 class="lead">Apakah Anda Ingin Menghapus Data Ini</h6>
                          <h5 class="text-danger"><?= $data['nama'] ?></h5>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button
                          type="button"
                          class="btn btn-secondary"
                          data-bs-dismiss="modal">
                          Batal
                        </button>
                        <button type="submit" name="hapus" class="btn btn-danger">Simpan</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <!-- Modal Hapus End -->
            <?php
            endwhile;
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Start -->
  <div
    class="modal fade"
    id="modalTambah"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    tabindex="-1"
    aria-labelledby="staticBackdropLiveLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="staticBackdropLiveLabel">
            Modal Tambah
          </h1>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"></button>
        </div>
        <form action="fun.php" method="post">
          <div class="modal-body">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan Nama Anda...">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="" class="form-select" required>
              <option value="">-- Pilih Status --</option>
              <option value="Tamu">Tamu</option>
              <option value="Member">Member</option>
              <option value="Mentor">Mentor</option>
            </select>
            <label for="pesan" class="form-label">Pesan</label>
            <textarea name="pesan" id="" rows="3" class="form-control" required placeholder="Masukkan Pesan Anda..."></textarea>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal">
              Batal
            </button>
            <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- Modal Tambah End -->
  <!-- Testimoni End -->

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