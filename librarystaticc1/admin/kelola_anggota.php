<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../index.php");
    exit;
}
include '../config/koneksi.php';

// Logika Hapus Anggota
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");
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
                text: 'Data anggota telah diperbarui.',
                icon: 'success',
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true,
                showClass: { popup: 'animate__animated animate__zoomIn animate__faster' }
            }).then(function() {
                window.location.href = 'kelola_anggota.php';
            });
        </script>
    </body>
    </html>
EOT;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Anggota - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 1200px;">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1>👥 Kelola Anggota</h1>
                <p>Manajemen data siswa dan status keanggotaan.</p>
            </div>
            <a href="dashboard.php" class="btn" style="background: var(--dark); color: white;">Kembali ke Dashboard</a>
        </header>

        <div class="form-card" style="padding: 0; overflow: hidden;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM users WHERE role='siswa' ORDER BY is_anggota ASC");
                    while($row = mysqli_fetch_assoc($query)){
                        $status_label = ($row['is_anggota'] == 1) ? 
                            '<span style="color: #2ecc71; font-weight: bold;">● Aktif</span>' : 
                            '<span style="color: #e74c3c; font-weight: bold;">● Pending</span>';
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <strong><?php echo ucwords($row['nama']); ?></strong>
                        </td>
                        <td>@<?php echo $row['username']; ?></td>
                        <td><?php echo $status_label; ?></td>
                        <td>
                            <a href="kelola_anggota.php?hapus=<?php echo $row['id_user']; ?>" 
                               style="color: #e74c3c; text-decoration: none; font-size: 13px; font-weight: 600;"
                               onclick="return confirm('Hapus akun siswa ini?')">
                               Hapus Akun
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <?php if(mysqli_num_rows($query) == 0): ?>
            <div style="text-align: center; padding: 50px; color: #636e72;">
                Belum ada siswa yang mendaftar.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>