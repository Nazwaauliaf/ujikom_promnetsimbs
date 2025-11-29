<?php
session_start();
if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;
}

require("function.php");
$id = $_GET['id'];

$data = query("SELECT * FROM data_buku WHERE id_buku = '$id'")[0];

if(isset($_POST['tombol_submit'])){
    if(ubah_data($_POST) > 0){
        echo "
            <script>
                alert('Data berhasil diubah!');
                document.location.href = 'index.php';
            </script>
        ";
    }else{
        echo "
            <script>
                alert('Data gagal diubah!');
                document.location.href = 'index.php';
            </script>
        ";
    }
}

$kategori = mysqli_query($conn, "SELECT * FROM data_kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light white bg-danger">
    <div class="container">
        <a class="navbar-brand text-white" href="#">SIMBS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<div class="p-4 container">
    <div class="row">
        <h1 class="mb-2">Ubah Data Buku</h1>
        <a href="index.php" class="mb-2">Kembali</a>
        <div class="col-md-6">
            <form action="" method="POST">
                <!-- Hidden ID -->
                <input type="hidden" name="id_buku" value="<?= $data['id_buku']; ?>">

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Buku</label>
                    <input type="text" class="form-control" name="nama_buku" value="<?= $data['nama_buku']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Deskripsi</label>
                    <input type="text" class="form-control" name="deskripsi" value="<?= $data['deskripsi']; ?>" required>
                </div>

                <!-- <div class="mb-3">
                    <label class="form-label fw-bold">Kategori</label> -->
                    <select name="kategori" class="form-control">
                        <option value="1" <?= $data['id_kategori']==1?'selected':'' ?>>Fiksi</option>
                        <option value="2" <?= $data['id_kategori']==2?'selected':'' ?>>Non-Fiksi</option>
                    </select>
                <!-- </div> -->

                <div class="mb-3">
                    <label class="form-label fw-bold">Tahun Terbit</label>
                    <input type="date" class="form-control" name="tahun_terbit" value="<?= $data['tahun_terbit']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Input</label>
                    <input type="date" class="form-control" name="tanggal_input" value="<?= $data['tanggal_input']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Penulis</label>
                    <input type="text" class="form-control" name="penulis" value="<?= $data['penulis']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Harga</label>
                    <input type="number" class="form-control" name="harga" value="<?= $data['harga']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Gambar Cover Buku</label>
                    <input type="text" class="form-control" name="cover_buku" value="<?= $data['cover_buku']; ?>" required>
                </div>

                <div class="mb-3">
                    <button type="submit" name="tombol_submit" class="btn-sm btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
