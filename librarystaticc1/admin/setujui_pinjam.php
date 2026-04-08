<?php
session_start();
include '../config/koneksi.php';

$id_transaksi = $_GET['id'];
$id_buku      = $_GET['id_buku'];

$update = mysqli_query($conn, "UPDATE transaksi SET status = 'pinjam' WHERE id_transaksi = '$id_transaksi'");

if ($update) {
    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");

    echo <<<EOT
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Proses Berhasil</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <style>
            body { 
                background-color: #ffffff; 
                display: flex; 
                justify-content: center; 
                align-items: center; 
                height: 100vh; 
                margin: 0;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            /* Menghilangkan border biru saat fokus di SweetAlert */
            .swal2-styled:focus { box-shadow: none !important; }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                title: 'Peminjaman Disetujui!',
                text: 'Status transaksi telah diperbarui dan stok dikurangi.',
                icon: 'success',
                iconColor: '#2ecc71',
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                allowOutsideClick: false,
                background: '#ffffff',
                // Animasi masuk ala aplikasi mobile (Shopee/Gojek)
                showClass: {
                    popup: 'animate__animated animate__zoomIn animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOut animate__faster'
                }
            }).then(function() {
                window.location.href = 'transaksi.php';
            });
        </script>
    </body>
    </html>
EOT;
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>