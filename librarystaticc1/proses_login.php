<?php
session_start(); // WAJIB di baris pertama
include 'config/koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']); 

// Query cari user
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    // Simpan semua data penting ke Session
    $_SESSION['id_user']  = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama']     = $data['nama']; // Ini yang akan tampil di Dashboard
    $_SESSION['role']     = $data['role'];

    if ($data['role'] == "admin") {
        header("location:admin/dashboard.php");
    } else {
        // SESUAI FLOWCHART: Cek Anggota
        if ($data['is_anggota'] == 1) {
            header("location:siswa/dashboard.php");
        } else {
            header("location:siswa/dashboard.php");
        }
    }
} else {
    // Jika gagal, berikan notifikasi yang jelas
    echo "<script>alert('Username atau Password Salah!'); window.location='index.php';</script>";
}
?>
