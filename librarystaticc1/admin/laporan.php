<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../index.php");
    exit;
}
include '../config/koneksi.php';

// Logika Kembalikan Buku (Update Status)
if(isset($_GET['kembali'])){
    $id_transaksi = $_GET['kembali'];
    $id_buku = $_GET['id_buku'];
    
    // 1. Update status transaksi jadi 'kembali'
    mysqli_query($conn, "UPDATE transaksi SET status='kembali', tgl_kembali='".date('Y-m-d')."' WHERE id_transaksi='$id_transaksi'");
    
    // 2. Kembalikan stok buku (+1)
    mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'");
    
    echo <<<EOT
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <style>
            body { background: #ffffff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'buku telah dikembalikan',
                icon: 'success',
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                showClass: { popup: 'animate__animated animate__zoomIn animate__faster' }
            }).then(function() {
                window.location.href = 'laporan.php';
            });
        </script>
    </body>
    </html>
EOT;;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman - Admin</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 1200px;">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1>📋 Laporan Transaksi</h1>
                <p>Data peminjaman dan pengembalian buku siswa.</p>
            </div>
            <a href="dashboard.php" class="btn" style="background: var(--dark); color: white;">Kembali ke Dashboard</a>
        </header>

        <div class="form-card" style="padding: 0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query JOIN untuk mengambil data dari 3 tabel sekaligus
                    $query = mysqli_query($conn, "SELECT transaksi.*, users.nama, buku.judul 
                                                FROM transaksi 
                                                JOIN users ON transaksi.id_user = users.id_user 
                                                JOIN buku ON transaksi.id_buku = buku.id_buku 
                                                ORDER BY transaksi.id_transaksi DESC");
                    
                    while($row = mysqli_fetch_assoc($query)){
                        $status_color = ($row['status'] == 'pinjam') ? '#e67e22' : '#2ecc71';
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo ucwords($row['nama']); ?></strong></td>
                        <td><?php echo $row['judul']; ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td>
                            <span style="color: <?php echo $status_color; ?>; font-weight: bold; font-size: 12px; text-transform: uppercase;">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['status'] == 'pinjam'): ?>
                                <a href="laporan.php?kembali=<?php echo $row['id_transaksi']; ?>&id_buku=<?php echo $row['id_buku']; ?>" 
                                   class="btn" style="background: #2ecc71; color: white; padding: 5px 12px; font-size: 11px;"
                                   onclick="return confirm('Konfirmasi pengembalian buku?')">
                                   Konfirmasi Kembali
                                </a>
                
                            <?php else: ?>
                                <span style="color: #636e72; font-size: 11px;">Dikembalikan pada: <br> <?php echo date('d M Y', strtotime($row['tgl_kembali'])); ?></span>
                            <?php endif; ?>
                            
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <?php if(mysqli_num_rows($query) == 0): ?>
            <div style="text-align: center; padding: 50px; color: #636e72;">
                Belum ada data transaksi peminjaman.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>