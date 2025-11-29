<?php
include 'koneksi.php'; // file koneksi database

if(isset($_POST['submit'])){
    $kategori = $_POST['kategori'];
    if(!empty($kategori)){
        mysqli_query($conn, "INSERT INTO data_kategori (kategori) VALUES ('$kategori')");
        header("Location: kategori.php");
        exit;
    } else {
        $error = "Nama kategori tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
</head>
<body>
    <h2>Tambah Kategori</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="kategori" placeholder="Nama Kategori" required>
        <button type="submit" name="submit">Tambah</button>
    </form>
    <br>
    <a href="kategori.php">Kembali ke Daftar Kategori</a>
</body>
</html>
