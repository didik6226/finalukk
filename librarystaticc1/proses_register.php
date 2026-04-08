<?php
include 'config/koneksi.php';

// Ambil data dari form
$nama     = mysqli_real_escape_string($conn, $_POST['nama']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Cek apakah username sudah ada untuk mencegah duplikat
$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Username sudah ada!'); window.location='register.php';</script>";
} else {
    // Query Insert - Pastikan kolom 'role' dan 'is_anggota' ada di DB Anda
    $query = "INSERT INTO users (nama, username, password, role, is_anggota) 
              VALUES ('$nama', '$username', '$password', 'siswa', 0)";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Register Berhasil!'); window.location='index.php';</script>";
    } else {
        // JIKA GAGAL, pesan ini akan muncul di layar:
        echo "Gagal Simpan ke Database. Error: " . mysqli_error($conn);
    }
}
?>