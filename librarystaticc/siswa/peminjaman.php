<?php
session_start();
include '../config/koneksi.php';

if ($_SESSION['role'] != "siswa") { header("location:../index.php"); exit; }

$id_siswa = $_SESSION['id_user'];

// Logika Pinjam tetap sama (Create)
if (isset($_GET['aksi']) && $_GET['aksi'] == 'pinjam') {
    $id_buku = $_GET['id'];
    $tgl_pinjam = date('Y-m-d');
    
    $query = "INSERT INTO transaksi (id_user, id_buku, tgl_pinjam, status) VALUES ('$id_siswa', '$id_buku', '$tgl_pinjam', 'pinjam')";
    if (mysqli_query($conn, $query)) {
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
        echo "<script>alert('Berhasil meminjam buku!'); window.location='peminjaman.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Katalog Buku</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/siswa.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 1100px;">
        <div style="display:flex; justify-content: space-between; align-items:center;">
            <h2>Katalog Buku Tersedia</h2>
            <a href="dashboard.php" class="btn btn-orange">Kembali</a>
        </div>
        
        <div class="book-grid">
            <?php
            $query_buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
            while ($b = mysqli_fetch_assoc($query_buku)) {
            ?>
                <div class="book-card">
                    <div class="book-info">
                        <span class="book-title"><?php echo $b['judul']; ?></span>
                        <p style="font-size: 12px; color: #b2bec3; margin: 0;">Oleh: <?php echo $b['pengarang']; ?></p>
                        <hr style="border: 0.5px solid #f1f2f6; margin: 10px 0;">
                        <p class="book-stock">Sisa Stok: <span class="stock-count"><?php echo $b['stok']; ?> Buku</span></p>
                    </div>
                    
                    <div class="card-actions">
                        <a href="detail_buku.php?id=<?php echo $b['id_buku']; ?>" class="btn-detail">
                            📖 Baca Selengkapnya
                        </a>
                        
                        <a href="peminjaman.php?aksi=pinjam&id=<?php echo $b['id_buku']; ?>" 
                           class="btn btn-blue" onclick="return confirm('Pinjam buku ini?')">
                           Pinjam Sekarang
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>