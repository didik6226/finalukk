  <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/siswa.css">
<?php
session_start();
include '../config/koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id'");
$b = mysqli_fetch_assoc($data);
?>
<div class="container">
    <h2>Detail Buku: <?php echo $b['judul']; ?></h2>
    <div style="display: flex; gap: 20px; margin-top:20px;">
        <div style="flex: 1;">
            <p><strong>Pengarang:</strong> <?php echo $b['pengarang']; ?></p>
            <p><strong>Kategori:</strong> <?php echo $b['kategori']; ?></p>
            <p><strong>Sinopsis:</strong></p>
            <p style="line-height: 1.6; color: #636e72;">
                <?php echo ($b['sinopsis']) ? $b['sinopsis'] : "Belum ada sinopsis untuk buku ini."; ?>
            </p>
            <br>
            <a href="dashboard.php" class="btn btn-blue">Kembali ke Katalog</a>
        </div>
    </div>
</div>