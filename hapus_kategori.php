<?php
include 'koneksi.php'; // file koneksi database

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM data_kategori WHERE id_kategori = $id");
    header("Location: kategori.php");
    exit;
}
?>
