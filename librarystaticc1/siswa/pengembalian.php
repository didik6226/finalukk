<?php
session_start();
include '../config/koneksi.php';

// Proteksi Halaman
if ($_SESSION['role'] != "siswa") {
    header("location:../index.php");
    exit;
}

$id_siswa = $_SESSION['id_user'];

// --- PROSES PENGEMBALIAN (UPDATE) ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'kembali') {
    $id_transaksi = $_GET['id_t'];
    $id_buku      = $_GET['id_b'];
    $tgl_kembali  = date('Y-m-d');

    // 1. Update status di tabel transaksi
    $query_update = "UPDATE transaksi SET 
                     tgl_kembali = '$tgl_kembali', 
                     status = 'kembali' 
                     WHERE id_transaksi = '$id_transaksi'";
    
    if (mysqli_query($conn, $query_update)) {
        // 2. Tambahkan kembali stok buku (+1)
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'");
        
        echo "<script>alert('Buku Telah Dikembalikan. Terima Kasih!'); window.location='pengembalian.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pengembalian Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>
    <div class="container">
        <h2>Menu Pengembalian Buku</h2>
        <p>Daftar buku yang sedang Anda pinjam:</p>
         <a href="dashboard.php" class="btn btn-blue" style="margin-bottom: 20px;"> Kembali ke Dashboard</a>
        <br><br>

        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr style="background-color: #2ecc71; color: white;">
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Ambil data transaksi milik siswa ini yang statusnya MASIH 'pinjam'
                $query_pinjam = mysqli_query($conn, "SELECT transaksi.*, buku.judul 
                                                     FROM transaksi 
                                                     JOIN buku ON transaksi.id_buku = buku.id_buku 
                                                     WHERE transaksi.id_user = '$id_siswa' 
                                                     AND transaksi.status = 'pinjam'");
                
                if (mysqli_num_rows($query_pinjam) == 0) {
                    echo "<tr><td colspan='4' align='center'>Anda tidak memiliki pinjaman aktif.</td></tr>";
                }

                while ($row = mysqli_fetch_array($query_pinjam)) {
                ?>
                <tr>
                    <td><?php echo $row['judul']; ?></td>
                    <td><?php echo $row['tgl_pinjam']; ?></td>
                    <td><span style="color:red; font-weight:bold;">Belum Kembali</span></td>
                    <td>
                        <a href="pengembalian.php?aksi=kembali&id_t=<?php echo $row['id_transaksi']; ?>&id_b=<?php echo $row['id_buku']; ?>" 
                           onclick="return confirm('Apakah Anda ingin mengembalikan buku ini?')" 
                           class="btn-green" style="padding: 5px 10px; font-size: 12px;">
                           Kembalikan Buku
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>