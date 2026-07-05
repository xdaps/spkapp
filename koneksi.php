<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "spkapp";

/* Buat koneksi */
$conn = mysqli_connect($servername, $username, $password, $dbname);

/* Cek koneksi */
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* Set charset (biar aman untuk teks) */
mysqli_set_charset($conn, "utf8");
?>