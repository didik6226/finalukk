<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "siswa") {
    header("location:../index.php");
    exit;
}
include '../config/koneksi.php';

$nama_user = $_SESSION['nama'];
$id_siswa  = $_SESSION['id_user'];

// --- LOGIKA PINJAM BUKU (PROSES CEPAT) ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'pinjam') {
    $id_buku = $_GET['id'];
    $tgl_pinjam = date('Y-m-d');
    
    // Cek stok kembali sebelum insert
    $cek = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku = '$id_buku'");
    $s = mysqli_fetch_assoc($cek);

    if ($s['stok'] > 0) {
        $query = "INSERT INTO transaksi (id_user, id_buku, tgl_pinjam, status) VALUES ('$id_siswa', '$id_buku', '$tgl_pinjam', 'pinjam')";
        if (mysqli_query($conn, $query)) {
            mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
            echo "<script>alert('Buku berhasil dipinjam!'); window.location='dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Maaf, stok sudah habis!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <title>Dashboard Siswa - Perpustakaan Digital</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/siswa.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 1100px;">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="margin: 0;">Halo, <?php echo ucwords($nama_user); ?>!</h1>
                <p style="color: #636e72; margin-top: 5px;">Mau baca buku apa hari ini?</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="riwayat.php" class="btn btn-orange">Riwayat Pinjam</a>
                <a href="../logout.php" class="btn btn-red" onclick="return confirm('Keluar?')">Logout</a>
            </div>
        </header>

        <hr style="border: 0.5px solid #eee; margin-bottom: 30px;">

        <section>
            <h2 style="margin-bottom: 20px;">📚 Koleksi Buku Tersedia</h2>
            
            <div class="book-grid">
    <?php
    include '../config/koneksi.php';
    $data_buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
    while ($b = mysqli_fetch_array($data_buku)) :
    ?>
    <div class="book-card">
        <div class="book-cover">
            <img src="../assets/img/<?php echo $b['cover']; ?>" alt="Cover">
            <div class="kategori-badge"><?php echo $b['kategori']; ?></div>
        </div>

        <div class="book-info">
            <h4 class="book-title"><?php echo $b['judul']; ?></h4>
            <p class="book-author">Oleh: <?php echo $b['pengarang']; ?></p>
            
            <div class="stok-status <?php echo ($b['stok'] > 0) ? 'stok-ready' : 'stok-empty'; ?>">
                <?php echo ($b['stok'] > 0) ? 'Stok: '.$b['stok'] : 'Stok Habis'; ?>
            </div>
        </div>

        <div class="card-actions">
            <a href="detail_buku.php?id=<?php echo $b['id_buku']; ?>" class="btn-detail">Detail</a>
            
            <?php if($b['stok'] > 0): ?>
            <a href="pinjam_proses.php?id=<?php echo $b['id_buku']; ?>" class="btn-pinjam" onclick="return confirm('Apakah Anda yakin ingin meminjam buku ini?')">
Pinjam Sekarang
</a>
            <?php else: ?>
                <button class="btn-disabled" disabled>Kosong</button>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>
        </section>
    </div>
</body>
</html>