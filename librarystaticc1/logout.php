<?php
session_start();
session_destroy();
?>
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
            title: 'Berhasil Keluar',
            text: 'Sesi Anda telah berakhir secara aman.',
            icon: 'success',
            showConfirmButton: false,
            timer: 1500,
            showClass: { popup: 'animate__animated animate__zoomIn animate__faster' }
        }).then(function() {
            window.location.href = 'index.php'; // Sesuaikan lokasi file login kamu
        });
    </script>
</body>
</html>