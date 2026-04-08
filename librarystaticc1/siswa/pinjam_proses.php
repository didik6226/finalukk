<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<?php
session_start();
include '../config/koneksi.php';

// 1. Cek Login
if (!isset($_SESSION['id_user'])) {
    die("Error: Anda harus login terlebih dahulu.");
}

if (isset($_GET['id'])) {
    $id_buku = $_GET['id'];
    $id_user = $_SESSION['id_user'];
    $tgl_pinjam = date('Y-m-d');
    $status = 'pending'; // Status awal adalah pending, menunggu admin

    // 2. Cek apakah buku ada dan stoknya tersedia
    $cek_buku = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku = '$id_buku'");
    $data_buku = mysqli_fetch_assoc($cek_buku);

    if (!$data_buku) {
        die("Error: Buku tidak ditemukan di database.");
    }

    if ($data_buku['stok'] > 0) {
        // 3. Masukkan ke tabel transaksi (Stok BELUM dikurangi di sini)
        // Pastikan nama kolom di bawah ini (id_user, id_buku, tgl_pinjam, status) sesuai dengan tabel transaksi kamu
        $query = "INSERT INTO transaksi (id_user, id_buku, tgl_pinjam, status) 
                  VALUES ('$id_user', '$id_buku', '$tgl_pinjam', '$status')";
        
        $eksekusi = mysqli_query($conn, $query);

        if ($eksekusi) {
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
                        title: 'Buku Ditambahkan!',
                        text: 'Tunggu Persetujuan Dari Admin Ya!',
                        icon: 'success',
                        iconColor: '#4f46e5',
                        showConfirmButton: false,
                        timer: 2500,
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
            // Jika error, tampilkan pesan error SQL-nya
            echo "Gagal memproses pinjaman: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Maaf, stok buku sedang kosong!'); window.location='dashboard.php';</script>";
    }
} else {
    header("location:dashboard.php");
}


?>