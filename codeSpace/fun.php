<?php
include_once 'koneksi.php';
$conn = mysqli_connect("localhost", "root", "", "code_space");

$tampil = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY id DESC");

$tampil1 = mysqli_query($conn, "SELECT * FROM testimoni ORDER BY id DESC LIMIT 3");

// Tambah Data
if (isset($_POST['simpan'])) {
    $query = mysqli_query($conn, "INSERT INTO testimoni (nama,status,pesan) VALUES ('$_POST[nama]','$_POST[status]','$_POST[pesan]')");

    if ($query) {
        echo "<script>alert('Simpan Data Berhasil!')
        document.location='testimoni.php';
        </script>";
    } else {
        echo "<script>alert('Simpan Data Berhasil!')
        document.location='testimoni.php';
        </script>";
    }
}

// Ubah Data
if (isset($_POST['ubah'])) {
    $query = mysqli_query($conn, "UPDATE testimoni SET nama='$_POST[nama]',status='$_POST[status]',pesan='$_POST[pesan]' WHERE id='$_POST[id]'");

    if ($query) {
        echo "<script>alert('Ubah Data Berhasil!')
        document.location='testimoni.php';
        </script>";
    } else {
        echo "<script>alert('Ubah Data Berhasil!')
        document.location='testimoni.php';
        </script>";
    }
}

// Hapus Data
if (isset($_POST['hapus'])) {
    $query = mysqli_query($conn, "DELETE FROM testimoni WHERE id='$_POST[id]'");

    if ($query) {
        echo "<script>alert('Hapus Data Berhasil!')
        document.location='testimoni.php';
        </script>";
    } else {
        echo "<script>alert('Hapus Data Berhasil!')
        document.location='testimoni.php';
        </script>";
    }
}



