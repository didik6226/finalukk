<?php
session_start();
include '../config/koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok      = $_POST['stok'];
    $sinopsis  = mysqli_real_escape_string($conn, $_POST['sinopsis']);

    // --- LOGIKA UPLOAD COVER ---
    $cover_final = 'default.jpg'; // Default jika tidak upload
    
    if (!empty($_FILES['cover']['name'])) {
        $nama_file   = $_FILES['cover']['name'];
        $tmp_file    = $_FILES['cover']['tmp_name'];
        $error_file  = $_FILES['cover']['error'];

        if ($error_file === 0) {
            $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
            // Memberi nama unik agar tidak bentrok (contoh: 171245678_432.jpg)
            $nama_baru = time() . "_" . rand(100, 999) . "." . $ekstensi;
            $target_dir = "../assets/img/";

            // Buat folder otomatis jika belum ada
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $path_tujuan = $target_dir . $nama_baru;

            if (move_uploaded_file($tmp_file, $path_tujuan)) {
                $cover_final = $nama_baru;
            }
        }
    }

    // --- QUERY INSERT KE DATABASE ---
    $query = "INSERT INTO buku (judul, pengarang, kategori, stok, sinopsis, cover) 
              VALUES ('$judul', '$pengarang', '$kategori', '$stok', '$sinopsis', '$cover_final')";

    if (mysqli_query($conn, $query)) {
       {
            // NOTIFIKASI ELEGAN FULL SCREEN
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
                        text: 'Data buku berhasil disimpan ke rak digital.',
                        icon: 'success',
                        iconColor: '#4f46e5',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true,
                        showClass: { popup: 'animate__animated animate__zoomIn animate__faster' }
                    }).then(function() {
                        window.location.href = 'dashboard.php';
                    });
                </script>
            </body>
            </html>
EOT;
            exit;
        }
    }
    } else {
        // Jika gagal, tampilkan error database
        echo "Database Error: " . mysqli_error($conn);
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku - Admin Pro</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body style="display: block; padding: 40px 0; background: #f4f7f6;">

    <div class="container" style="max-width: 750px;">
        <header style="margin-bottom: 25px;">
            <a href="dashboard.php" style="text-decoration: none; color: var(--primary); font-weight: 600;">← Kembali ke List Buku</a>
            <h2 style="margin-top: 10px; font-weight: 700;">📦 Tambah Koleksi Buku</h2>
            <p style="color: #636e72;">Lengkapi formulir di bawah untuk menambah buku ke katalog.</p>
        </header>

        <div class="form-card" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">Judul Buku</label>
                    <input type="text" name="judul" placeholder="Masukkan judul lengkap" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Nama Pengarang</label>
                        <input type="text" name="pengarang" placeholder="Penulis buku" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Kategori</label>
                        <select name="kategori" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Fiksi">Fiksi</option>
                            <option value="Edukasi">Edukasi</option>
                            <option value="Teknologi">Teknologi</option>
                            <option value="Sains">Sains</option>
                            <option value="Sejarah">Sejarah</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Jumlah Stok</label>
                        <input type="number" name="stok" placeholder="0" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Cover Buku (JPG/PNG)</label>
                        <input type="file" name="cover" accept="image/*" style="width: 100%; padding: 8px;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">Sinopsis Singkat</label>
                    <textarea name="sinopsis" rows="4" placeholder="Tuliskan ringkasan isi buku..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; resize: vertical;"></textarea>
                </div>

                <div class="btn-group" style="display: flex; gap: 15px;">
                    <button type="submit" name="simpan" class="btn" style="background: var(--primary); color: white; flex: 2; padding: 15px; border-radius: 10px; font-weight: 600; border: none; cursor: pointer;">Simpan ke Katalog</button>
                    <a href="dashboard.php" class="btn" style="background: #eee; color: #636e72; flex: 1; text-align: center; padding: 15px; border-radius: 10px; text-decoration: none; font-weight: 600;">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>