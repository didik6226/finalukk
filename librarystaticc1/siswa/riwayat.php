<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("location:../index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <title>Riwayat Pinjam - Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/siswa.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body style="background-color: #f4f7f6; padding: 30px 0;">

    <div class="container" style="max-width: 800px;">
        <header style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2 style="font-weight: 700; color: #2d3436; margin: 0;">📜 Riwayat Peminjaman</h2>
                <p style="color: #636e72; margin-top: 5px;">Daftar buku yang Anda pinjam saat ini dan sebelumnya.</p>
            </div>
            <a href="dashboard.php" class="btn-detail" style="padding: 10px 20px; text-decoration: none; background: #fff; border: 1px solid #ddd; color: #333; border-radius: 8px;">Kembali</a>
        </header>

        <div class="riwayat-wrapper">
            <?php
            // Query JOIN untuk mendapatkan detail buku dari tabel buku
            $sql = "SELECT transaksi.*, buku.judul, buku.cover, buku.pengarang 
                    FROM transaksi 
                    JOIN buku ON transaksi.id_buku = buku.id_buku 
                    WHERE transaksi.id_user = '$id_user' 
                    ORDER BY transaksi.id_transaksi DESC";
            
            $query = mysqli_query($conn, $sql);

            if (mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)){
                    $is_pinjam = ($row['status'] == 'pinjam');
            ?>
            <div class="riwayat-card">
                <div class="riwayat-left">
                    <div class="riwayat-img">
            <img src="../assets/img/<?php echo $row['cover']; ?>" alt="Cover">
        </div>
                <div class="riwayat-text">
            <h4 class="riwayat-judul"><?php echo $row['judul']; ?></h4>
            <div class="riwayat-dates">
                <span>📅 Request: <?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></span>
            </div>
        </div>
    </div>

    <div class="riwayat-right">
        <?php 
            // Logika Penentuan Label Status
            $status = $row['status'];
            $class_status = "";
            $label_status = "";

            if ($status == 'pending') {
                $class_status = "badge-pending";
                $label_status = "⏳ Menunggu Persetujuan";
            } elseif ($status == 'pinjam') {
                $class_status = "badge-pinjam";
                $label_status = "📍 Sedang Dipinjam";
            } elseif ($status == 'kembali') {
                $class_status = "badge-kembali";
                $label_status = "✅ Sudah Kembali";
            } else {
                $class_status = "badge-ditolak";
                $label_status = "❌ Ditolak";
            }
        ?>
        <span class="status-badge <?php echo $class_status; ?>">
            <?php echo $label_status; ?>
        </span>
    </div>
</div>
            <?php 
                } 
            } else {
                echo "<div style='text-align:center; padding: 40px; background:white; border-radius:15px;'>
                        <p style='color:#b2bec3;'>Belum ada riwayat peminjaman.</p>
                      </div>";
            }
            ?>
        </div>
    </div>

</body>
</html>