<?php
$host = "127.0.0.1";   // bukan localhost
$user = "root";        // username mysql
$pass = "";            // password mysql (kosong default XAMPP/MAMP)
$db   = "bmkg_map";    // database yang kamu pakai

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
