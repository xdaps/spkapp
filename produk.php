<?php
include "koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Produk</title>

<link rel="stylesheet" href="css/style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* ===========================
   PAGE
=========================== */

.page-container{
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}

/* ===========================
HEADER
=========================== */

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h2{
    font-size:34px;
    color:#2d2d2d;
    font-weight:700;
}

.page-header h2 i{
    color:#5b43f1;
}

/* ===========================
BUTTON
=========================== */

.btn-gradient{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:12px 24px;

    border-radius:12px;

    text-decoration:none;

    color:#fff;

    background:linear-gradient(135deg,#6c4df6,#4b2ed6);

    font-weight:600;

    transition:.3s;
}

.btn-gradient:hover{
    transform:translateY(-2px);
}

/* ===========================
SEARCH
=========================== */

.search-box{

    margin-bottom:20px;

    display:flex;

    justify-content:flex-end;

}

.search-box input{

    width:320px;

    padding:12px 18px;

    border-radius:30px;

    border:1px solid #ddd;

    outline:none;

    font-size:15px;

}

/* ===========================
CARD
=========================== */

.table-card{

    background:#fff;

    border-radius:20px;

    padding:25px;

    box-shadow:0 15px 40px rgba(0,0,0,.08);

}

/* ===========================
TABLE
=========================== */

table{

    width:100%;

    border-collapse:collapse;

}

thead{

    background:#f6f5ff;

}

thead th{

    padding:18px;

    color:#4b2ed6;

    font-size:15px;

    text-align:left;

}

tbody td{

    padding:18px;

    border-bottom:1px solid #eee;

    font-size:15px;

}

tbody tr:hover{

    background:#fafaff;

}

/* ===========================
ACTION BUTTON
=========================== */

.action{

    display:flex;

    gap:10px;

}

.btn-edit{

    background:#e9f1ff;

    color:#2563eb;

    width:38px;

    height:38px;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:10px;

    text-decoration:none;

}

.btn-delete{

    background:#ffe9e9;

    color:#ef4444;

    width:38px;

    height:38px;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:10px;

    text-decoration:none;

}

.btn-edit:hover,
.btn-delete:hover{

    transform:scale(1.05);

}

</style>

</head>

<body>

<!-- Navbar -->
<?php include 'navbar.php'; ?>

<div class="page-container">

<div class="page-header">

<h2>
<i class="bi bi-box-seam"></i>
Data Produk
</h2>

<a href="input.php" class="btn-gradient">
<i class="bi bi-plus-circle"></i>
Tambah Produk
</a>

</div>

<div class="search-box">

<input
type="text"
id="searchProduk"
placeholder="Cari nama produk...">

</div>

<div class="table-card">

<table id="produkTable">

<thead>

<tr>

<th width="80">No</th>

<th>Nama Produk</th>

<th width="150">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['nama']); ?></td>

<td>

<div class="action">

<a href="edit.php?id=<?= $row['id']; ?>&from=produk"
   class="action-edit">
    <i class="bi bi-pencil-fill"></i>
</a>

<a
href="hapus.php?id=<?= $row['id']; ?>"
class="btn-delete"
onclick="return confirm('Yakin ingin menghapus produk ini?')"
title="Hapus">

<i class="bi bi-trash-fill"></i>

</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script>

const input=document.getElementById("searchProduk");

input.addEventListener("keyup",function(){

let keyword=this.value.toLowerCase();

let rows=document.querySelectorAll("#produkTable tbody tr");

rows.forEach(function(row){

let nama=row.cells[1].innerText.toLowerCase();

row.style.display=nama.includes(keyword) ? "" : "none";

});

});

</script>

</body>
</html>