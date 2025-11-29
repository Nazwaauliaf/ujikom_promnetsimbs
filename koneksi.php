<?php

$server = "localhost";
$user = "root";
$password = "";
$database = "simbs";

// Membuat koneksi dan menyimpan objek koneksi ke $conn
$conn = mysqli_connect($server, $user, $password, $database);

// Cek apakah koneksi berhasil atau gagal
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>