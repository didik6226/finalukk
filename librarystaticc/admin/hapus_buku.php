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
            echo "<script>alert('Buku dan riwayatnya berhasil dihapus!'); window.location='dashboard.php';</script>";
        } else {
            echo "Gagal: " . mysqli_error($conn);
        }
    }
}
?>