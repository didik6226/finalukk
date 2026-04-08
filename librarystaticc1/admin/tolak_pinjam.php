<?php
session_start();
include '../config/koneksi.php';

$id_transaksi = $_GET['id'];

$tolak = mysqli_query($conn, "UPDATE transaksi SET status = 'ditolak' WHERE id_transaksi = '$id_transaksi'");

if ($tolak) {
    echo <<<EOT
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <style>
            body { background: #ffffff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: sans-serif; }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                title: 'Permintaan Ditolak',
                text: 'Transaksi ini telah dibatalkan.',
                icon: 'info',
                iconColor: '#e74c3c',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                showClass: { popup: 'animate__animated animate__zoomIn animate__faster' },
                hideClass: { popup: 'animate__animated animate__fadeOut animate__faster' }
            }).then(function() {
                window.location.href = 'transaksi.php';
            });
        </script>
    </body>
    </html>
EOT;
}
?>