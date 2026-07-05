<?php
session_start();
include 'koneksi.php';

if (isset($_POST['tambah'])) {

    // Ambil data dari form
    $nama        = $_POST['nama'];
    $permintaan  = $_POST['permintaan'];
    $margin      = $_POST['margin'];
    $modal       = $_POST['modal'];
    $resiko      = $_POST['resiko'];

    // Jenis kriteria
    $jenis_permintaan = "benefit";
    $jenis_margin     = "benefit";
    $jenis_modal      = "cost";
    $jenis_resiko     = "cost";

    // Validasi
    if (
        empty($nama) ||
        empty($permintaan) ||
        empty($margin) ||
        empty($modal) ||
        empty($resiko)
    ) {
        echo "Semua data harus diisi!";
        exit;
    }

    // Hilangkan spasi di awal/akhir
$nama = trim($_POST['nama']);

// Cek apakah produk sudah ada
$cek = mysqli_query($conn, "SELECT id FROM produk WHERE LOWER(nama)=LOWER('$nama')");

if(mysqli_num_rows($cek) > 0){

    echo "<script>
            alert('Produk sudah ada!');
            window.location='input.php';
          </script>";
    exit;
}

    // Query insert
    $query = "INSERT INTO produk
    (
        nama,
        permintaan,
        margin,
        modal,
        resiko,
        jenis_permintaan,
        jenis_margin,
        jenis_modal,
        jenis_resiko
    )
    VALUES
    (
        '$nama',
        '$permintaan',
        '$margin',
        '$modal',
        '$resiko',
        '$jenis_permintaan',
        '$jenis_margin',
        '$jenis_modal',
        '$jenis_resiko'
    )";

    // Eksekusi query
    if (mysqli_query($conn, $query)) {

        header("Location: input.php");
        exit;

    } else {

        echo "Error: " . mysqli_error($conn);

    }

} else {

    header("Location: input.php");
    exit;

}
?>