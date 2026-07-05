<?php
include "koneksi.php";

if(!isset($_GET['id'])){
    header("Location: produk.php");
    exit;
}

$id = (int)$_GET['id'];
$from = isset($_GET['from']) ? $_GET['from'] : 'produk';

// Ambil data produk
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    die("Data tidak ditemukan");
}

// Proses update
if(isset($_POST['update'])){

    $nama       = mysqli_real_escape_string($conn,$_POST['nama']);
    $permintaan = $_POST['permintaan'];
    $margin     = $_POST['margin'];
    $modal      = $_POST['modal'];
    $resiko     = $_POST['resiko'];

    $update = mysqli_query($conn,"
        UPDATE produk
        SET
            nama='$nama',
            permintaan='$permintaan',
            margin='$margin',
            modal='$modal',
            resiko='$resiko'
        WHERE id='$id'
    ");

    if($from == "input"){
    $redirect = "input.php";
    }else{
        $redirect = "produk.php";
    }

    echo "<script>
    alert('Data berhasil diupdate');
    window.location='$redirect';
    </script>";
exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

   <div class="form-card">

    <h1>Edit Produk</h1>

    <form method="POST">

        <!-- Nama Produk -->
        <div class="form-group">
            <label class="field-label">Nama Produk</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                value="<?= htmlspecialchars($data['nama']); ?>"
                required
            >
        </div>

        <div class="grid-2">

            <!-- Permintaan -->
            <div class="form-group">
                <label class="field-label">Tingkat Permintaan</label>

                <div class="radio-group">
                    <?php for($i=1;$i<=5;$i++): ?>
                        <label class="radio-card">
                            <input
                                type="radio"
                                name="permintaan"
                                value="<?= $i ?>"
                                <?= ($data['permintaan']==$i) ? 'checked' : '' ?>
                            >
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
                            <input
                                type="radio"
                                name="margin"
                                value="<?= $i ?>"
                                <?= ($data['margin']==$i) ? 'checked' : '' ?>
                            >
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
                                <?= ($data['modal']==$i) ? 'checked' : '' ?>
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
                                <?= ($data['resiko']==$i) ? 'checked' : '' ?>
                            >
                            <span><?= $i ?></span>
                        </label>
                    <?php endfor; ?>
                </div>

                <small>1 = Risiko Sangat Tinggi | 5 = Risiko Sangat Rendah</small>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" name="update" class="btn-gradient">
                <i class="bi bi-check-circle"></i>
                Update Produk
            </button>
        </div>

    </form>

</div>

</body>
</html>