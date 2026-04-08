<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<?php
session_start();
include '../config/koneksi.php';

if (isset($_GET['id_buku'])) {
    $id_buku = $_GET['id_buku'];

    // 1. Ambil nama cover untuk dihapus dari folder
    $cari = mysqli_query($conn, "SELECT cover FROM buku WHERE id_buku = '$id_buku'");
    $data = mysqli_fetch_assoc($cari);

    if ($data) {
        // Hapus file fisik jika ada
        if ($data['cover'] != 'default.jpg' && file_exists("../assets/img/" . $data['cover'])) {
            unlink("../assets/img/" . $data['cover']);
        }

        // 2. Hapus buku (Tabel transaksi akan terhapus otomatis oleh database karena CASCADE)
        $hapus = mysqli_query($conn, "DELETE FROM buku WHERE id_buku = '$id_buku'");

        if ($hapus) {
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
                title: 'Data Dihapus',
                text: 'Buku telah berhasil dibersihkan dari sistem.',
                icon: 'success',
                showConfirmButton: false,
                timer: 1800,
                timerProgressBar: true,
                showClass: { popup: 'animate__animated animate__zoomIn animate__faster' }
            }).then(function() {
                window.location.href = 'dashboard.php';
            });
        </script>
    </body>
    </html>
EOT;
} else {
    echo "Gagal menghapus: " . mysqli_error($conn);
}
    }
}
?>