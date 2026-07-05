<?php
include 'koneksi.php';

$id = $_GET['id'];

/* Hapus data */
mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");

/* Kembali */
header("Location: input.php");
?>