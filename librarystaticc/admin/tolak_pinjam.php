<?php
session_start();
include '../config/koneksi.php';

$id_transaksi = $_GET['id'];

// Update status jadi ditolak
$tolak = mysqli_query($conn, "UPDATE transaksi SET status = 'ditolak' WHERE id_transaksi = '$id_transaksi'");

if ($tolak) {
    echo "<script>alert('Permintaan Pinjam Ditolak.'); window.location='transaksi.php';</script>";
}
?>