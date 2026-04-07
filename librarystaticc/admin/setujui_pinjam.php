<?php
session_start();
include '../config/koneksi.php';

$id_transaksi = $_GET['id'];
$id_buku = $_GET['id_buku'];

// 1. Update status transaksi
$update = mysqli_query($conn, "UPDATE transaksi SET status = 'pinjam' WHERE id_transaksi = '$id_transaksi'");

if ($update) {
    // 2. Kurangi stok buku hanya jika disetujui
    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
    
    echo "<script>alert('Peminjaman Berhasil Disetujui!'); window.location='transaksi.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>