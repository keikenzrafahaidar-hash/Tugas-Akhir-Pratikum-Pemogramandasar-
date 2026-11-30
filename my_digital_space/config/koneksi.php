<?php

// Pengaturan database
$host = "localhost";
$user = "root";
$password = "";
$database = "my_digital_space";

// Menghubungkan PHP dengan database MySQL
$koneksi = mysqli_connect($host, $user, $password, $database);

// Mengecek apakah koneksi berhasil (Conditional)
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>