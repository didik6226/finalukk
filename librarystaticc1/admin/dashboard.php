<?php
session_start();
// Proteksi: Hanya Admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../index.php");
    exit;
}
include '../config/koneksi.php';

// Ambil statistik sederhana
$total_buku = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku"));
$total_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi WHERE status='pinjam'"));
$total_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='siswa'"));
// Tambahkan di bagian atas dashboard.php (setelah query statistik lainnya)
$total_anggota = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='siswa' AND is_anggota=1"));
$pending_anggota = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='siswa' AND is_anggota=0"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Perpustakaan Digital</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
  
    <div class="container" style="max-width: 1200px;">
        <header style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <strong><?php echo $_SESSION['nama']; ?></strong> (Administrator)</p>
            </div>  
            <a href="transaksi.php" class="btn btn-red" >Permintaan Pinjam (Approval)</a>
            <a href="../logout.php" class="btn btn-red" onclick="return confirm('Keluar dari sistem?')">Logout</a>
        </header>
        <div class="menu-flex" style="margin-bottom: 20px;">
            <a href="dashboard.php" class="btn" style="background: var(--primary); color:white;">Buku</a>
            <a href="kelola_anggota.php" class="btn" style="background: #eee; color: var(--dark);">Data Anggota</a>
            <a href="laporan.php" class="btn" style="background: #eee; color: var(--dark);">Laporan Pinjam</a>
        </div>
       
        <hr style="margin: 40px 0; border: 0.5px solid #eee;">

        <section>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>📦 Manajemen Koleksi Buku</h2>
                <a href="tambah_buku.php" class="btn btn-blue">+ Tambah Buku Baru</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data_buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
                    while ($b = mysqli_fetch_array($data_buku)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo $b['judul']; ?></strong></td>
                        <td><?php echo $b['pengarang']; ?></td>
                        <td><?php echo $b['stok']; ?> Eks</td>
                        <td>
                        <a href="edit_buku.php?id=<?php echo $b['id_buku']; ?>" class="badge bg-warning">Edit</a>
                        <a href="hapus_buku.php?id_buku=<?php echo $b['id_buku']; ?>" 
                        class="btn-hapus" 
                        onclick="return confirm('Yakin ingin menghapus buku ini? Gambar juga akan terhapus.')"
                        style="color: #e74c3c; text-decoration: none; font-weight: bold; border: 1px solid #e74c3c; padding: 5px 10px; border-radius: 5px;">
                        Hapus
</a>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
