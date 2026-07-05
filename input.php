<?php
include 'koneksi.php';
// Ambil semua data produk
$query = mysqli_query($conn, "SELECT * FROM produk");

$produk = [];

while($row = mysqli_fetch_assoc($query)){
    $produk[] = $row;
}

$totalProduk = count($produk);

/*=============================
BOBOT KRITERIA
==============================*/

$bobot = [
    'permintaan' => 4,
    'margin'     => 3,
    'modal'      => 2,
    'resiko'     => 1
];

$totalBobot = array_sum($bobot);

foreach($bobot as $k=>$v){
    $bobot[$k] = $v/$totalBobot;
}

/*=============================
HITUNG NILAI S
==============================*/

$totalS = 0;
$hasil = [];

foreach($produk as $p){

    $w1 = $bobot['permintaan'];      // benefit
    $w2 = $bobot['margin'];          // benefit
    $w3 = -$bobot['modal'];          // cost
    $w4 = -$bobot['resiko'];         // cost

    $S =
        pow($p['permintaan'],$w1) *
        pow($p['margin'],$w2) *
        pow($p['modal'],$w3) *
        pow($p['resiko'],$w4);

    $totalS += $S;

    $hasil[] = [
        'id'=>$p['id'],
        'nama'=>$p['nama'],
        'permintaan'=>$p['permintaan'],
        'margin'=>$p['margin'],
        'modal'=>$p['modal'],
        'resiko'=>$p['resiko'],
        'S'=>$S
    ];
}

/*=============================
HITUNG NILAI V
==============================*/

foreach($hasil as $i=>$h){

    $hasil[$i]['V']=$h['S']/$totalS;

}

/*=============================
RANKING
==============================*/

usort($hasil,function($a,$b){

    return $b['V'] <=> $a['V'];

});

$rank=1;

foreach($hasil as $i=>$h){

    $hasil[$i]['ranking']=$rank++;

}

$rows=$hasil;
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Input Data Produk | SPK WP</title>

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="css/style.css">

</head>
<body>

<!-- Navbar -->

<?php include 'navbar.php'; ?>

<div class="container">

    <!-- FORM INPUT -->
    <div class="form-card fade-up" style="animation-delay:.05s">

        <h1><i class="bi bi-box-seam me-2"></i>Input Data Produk</h1>
        <p class="subtitle">
            Masukkan data produk untuk analisis kelayakan menggunakan metode Weighted Product
        </p>

        <form method="POST" action="proses_input.php">

            <!-- Nama -->
            <div class="form-group">
                <label class="field-label">Nama Produk</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Air Mineral" required>
            </div>

            <div class="grid-2">

                <!-- Permintaan -->
               <div class="form-group">
    <label class="field-label">Tingkat Permintaan</label>

    <div class="radio-group">
        <?php for($i=1;$i<=5;$i++): ?>

        <label class="radio-card">
        <input type="radio"
        name="permintaan"
        value="<?= $i ?>"
        <?= $i==3 ? 'checked' : '' ?>>
        <span><?= $i ?></span>
        </label>

        <?php endfor; ?>
</div>

    <small>1 = Sangat Rendah | 5 = Sangat Tinggi</small>
</div>

                <!-- Margin -->
                <div class="form-group">
    <label class="field-label">Margin Keuntungan</label>

                <div class="radio-group">
            <?php for($i=1;$i<=5;$i++): ?>

            <label class="radio-card">
            <input type="radio"
            name="margin"
            value="<?= $i ?>"
            <?= $i==3 ? 'checked' : '' ?>>
            <span><?= $i ?></span>
            </label>

            <?php endfor; ?>
</div>

    <small>1 = Sangat Rendah | 5 = Sangat Tinggi</small>
</div>

                <!-- Modal -->
                <div class="form-group">
                    <label class="field-label">Modal</label>

    <div class="radio-group">
        <?php for($i=1;$i<=5;$i++): ?>
            <label class="radio-card">
                <input
                    type="radio"
                    name="modal"
                    value="<?= $i ?>"
                    <?= $i==3 ? "checked" : "" ?>
                >
                <span><?= $i ?></span>
            </label>
        <?php endfor; ?>
    </div>

    <small>1 = Modal Sangat Tinggi | 5 = Modal Sangat Rendah</small>
</div>

                <!-- Risiko -->
                <div class="form-group">
                    <label class="field-label">Risiko Tidak Terjual</label>

                    <div class="radio-group">
                        <?php for($i=1;$i<=5;$i++): ?>
                            <label class="radio-card">
                                <input
                                    type="radio"
                                    name="resiko"
                                    value="<?= $i ?>"
                                    <?= $i==3 ? "checked" : "" ?>
                                >
                                <span><?= $i ?></span>
                            </label>
                        <?php endfor; ?>
                    </div>

                    <small>1 = Risiko Sangat Tinggi | 5 = Risiko Sangat Rendah</small>
                </div>

                </div>

            <div class="form-actions">
    <button type="submit" name="tambah" class="btn-gradient">
        <i class="bi bi-plus-circle"></i>
        Tambah Produk
    </button>
</div>
</div>
</form>
        

    <!-- DATA PRODUK -->
                <div class="data-card fade-up">
                <div class="card-head">

                <h2>
                    <i class="bi bi-table me-1"></i>
                    Data Produk (<?= $totalProduk; ?>)
                </h2>

                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        id="searchProduk"
                        placeholder="Cari nama produk..."
                    >
                </div>

            </div>
        <div class="table-responsive">

            <table id="produkTable">

                <thead>

                <tr>

                <th>No</th>

                <th>Nama Produk</th>

                <th>Permintaan</th>

                <th>Margin</th>

                <th>Modal</th>

                <th>Risiko</th>

                <th>Nilai S</th>

                <th>Nilai V</th>

                <th>Ranking</th>

                <th>Aksi</th>

                </tr>

                </thead>

                <tbody>

<?php
$no=1;
foreach($rows as $row):
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['permintaan']; ?></td>

<td><?= $row['margin']; ?></td>

<td><?= $row['modal']; ?></td>

<td><?= $row['resiko']; ?></td>

<td><?= number_format($row['S'],5); ?></td>

<td><?= number_format($row['V'],5); ?></td>

<td><?php

if($row['ranking']==1){

        echo "<span class='badge bg-success'>🥇 1</span>";

        }elseif($row['ranking']==2){

        echo "<span class='badge bg-primary'>🥈 2</span>";

        }elseif($row['ranking']==3){

        echo "<span class='badge bg-warning text-dark'>🥉 3</span>";

        }else{

        echo $row['ranking'];

}

?></td>

<td>
<a href="edit.php?id=<?= $row['id']; ?>&from=input"
   class="action-edit">
    <i class="bi bi-pencil-fill"></i>
</a>
<a href="hapus.php?id=<?= $row['id']; ?>"
onclick="return confirm('Yakin ingin menghapus?')"
class="action-link action-delete">

<i class="bi bi-trash-fill"></i>

</a>
</td>

</tr>

<?php endforeach; ?>

</tbody>

            </table>

        </div>

    </div>

</div>

<script>

const search = document.getElementById("searchProduk");
const table = document.getElementById("produkTable");

search.addEventListener("keyup", function(){

    let keyword = this.value.toLowerCase();

    let rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");

    for(let i=0;i<rows.length;i++){

        let nama = rows[i].cells[1].textContent.toLowerCase();

        if(nama.indexOf(keyword) > -1){

            rows[i].style.display = "";

        }else{

            rows[i].style.display = "none";

        }

    }

});

</script>

</body>
</html>