<?php
session_start();
include '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id'");
$b = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail - <?php echo $b['judul']; ?></title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/siswa.css">
</head>
<body>
    <div class="container" style="max-width: 900px; padding-top: 50px;">
        <a href="dashboard.php" style="text-decoration:none; color: #4c6ef5;">← Kembali</a>
        
        <div style="display: flex; gap: 40px; margin-top: 30px; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <img src="../assets/img/<?php echo $b['cover']; ?>" style="width: 300px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            
            <div>
                <span style="color: #4c6ef5; font-weight: bold;"><?php echo $b['kategori']; ?></span>
                <h1 style="margin: 10px 0;"><?php echo $b['judul']; ?></h1>
                <p style="color: #636e72;">Penulis: <strong><?php echo $b['pengarang']; ?></strong> | Stok: <?php echo $b['stok']; ?></p>
                <hr style="margin: 20px 0; border: 0.5px solid #eee;">
                <h3>Sinopsis</h3>
                <p style="line-height: 1.8; color: #2d3436;"><?php echo nl2br($b['sinopsis']); ?></p>
                
                <div style="margin-top: 30px;">
                    <a href="pinjam_proses.php?id=<?php echo $b['id_buku']; ?>" class="btn-pinjam" style="padding: 12px 40px;">Pinjam Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>