<?php
$host = "localhost";
$username = "root";
$pass = "";
$db = "db_portopolio";

// Membuat koneksi ke database MySQL
$conn = mysqli_connect($host, $username, $pass, $db);

// Memeriksa apakah koneksi berhasil
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>