<?php
$host = "127.0.0.1";  // jangan pakai "localhost"
$user = "root";       // user MySQL kamu
$pass = "";           // password MySQL kamu (kalau ada tulis)
$db   = "bmkg_map";   // database

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
