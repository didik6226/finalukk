<?php
session_start();
include '../config/koneksi.php';

// GANTI 'NAMA_TABEL_KAMU' dengan nama tabel yang ada di phpMyAdmin (contoh: anggota atau user)
$nama_tabel_user = "users"; 

$sql = "SELECT transaksi.*, buku.judul, $nama_tabel_user.nama 
        FROM transaksi 
        JOIN buku ON transaksi.id_buku = buku.id_buku 
        JOIN $nama_tabel_user ON transaksi.id_user = $nama_tabel_user.id_user 
        WHERE transaksi.status = 'pending'";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Error pada Query: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Approval Pinjaman - Admin</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        .approval-container { padding: 40px; background: #f8f9fa; min-height: 100vh; }
        .table-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #eee; color: #636e72; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .badge-user { background: #edf2ff; color: #4c6ef5; padding: 5px 10px; border-radius: 5px; font-weight: 600; }
        .btn-approve { background: #2ecc71; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; margin-right: 5px; }
        .btn-reject { background: #e74c3c; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; }
        .btn-approve:hover { background: #27ae60; }
    </style>
</head>
<body>
    <div class="approval-container">
        <div style="margin-bottom: 30px;">
            <h2 style="margin:0;">📩 Persetujuan Pinjam</h2>
            <p style="color: #636e72;">Konfirmasi permintaan peminjaman buku dari siswa.</p>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tgl Request</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><span class="badge-user"><?php echo $row['nama']; ?></span></td>
                            <td><strong><?php echo $row['judul']; ?></strong></td>
                            <td><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                            <td>
                                <a href="setujui_pinjam.php?id=<?php echo $row['id_transaksi']; ?>&id_buku=<?php echo $row['id_buku']; ?>" class="btn-approve">Setujui</a>
                                <a href="tolak_pinjam.php?id=<?php echo $row['id_transaksi']; ?>" class="btn-reject" onclick="return confirm('Tolak permintaan ini?')">Tolak</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 40px; color: #b2bec3;">Tidak ada permintaan pending.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <br>
        <a href="dashboard.php" class="btn-detail" style="text-decoration: none; display: inline-block; padding: 10px 20px;">
        Kembali
    </a>
    </div>
</body>
</html>