<?php
session_start();
include '../config/koneksi.php';

// 1. Ambil ID dari URL
$id = $_GET['id'];
$query_ambil = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id'");
$data = mysqli_fetch_array($query_ambil);

// Jika ID tidak ditemukan
if (!$data) {
    header("location:dashboard.php");
    exit;
}

if (isset($_POST['update'])) {
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok      = $_POST['stok'];
    $sinopsis  = mysqli_real_escape_string($conn, $_POST['sinopsis']);

    // Logika Update Cover
    if (!empty($_FILES['cover']['name'])) {
        $nama_file = $_FILES['cover']['name'];
        $tmp_file  = $_FILES['cover']['tmp_name'];
        $ekstensi  = pathinfo($nama_file, PATHINFO_EXTENSION);
        $cover_baru = time() . "_" . $nama_file;
        $path = "../assets/img/" . $cover_baru;

        if (move_uploaded_file($tmp_file, $path)) {
            // Hapus cover lama jika bukan default.jpg
            if ($data['cover'] != 'default.jpg' && file_exists("../assets/img/" . $data['cover'])) {
                unlink("../assets/img/" . $data['cover']);
            }
            $query = "UPDATE buku SET judul='$judul', pengarang='$pengarang', kategori='$kategori', stok='$stok', sinopsis='$sinopsis', cover='$cover_baru' WHERE id_buku='$id'";
        }
    } else {
        // Jika cover tidak diganti, biarkan cover lama
        $query = "UPDATE buku SET judul='$judul', pengarang='$pengarang', kategori='$kategori', stok='$stok', sinopsis='$sinopsis' WHERE id_buku='$id'";
    }

    if (mysqli_query($conn, $query)) {
    echo <<<EOT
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
                title: 'Perubahan Disimpan',
                text: 'Data buku telah berhasil diperbarui.',
                icon: 'success',
                iconColor: '#f39c12',
                showConfirmButton: false,
                timer: 1800,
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
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Buku - Admin</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="container" style="max-width: 700px; padding: 40px 0;">
        <h2>📝 Edit Data Buku</h2>
        <div class="form-card">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Pengarang</label>
                        <input type="text" name="pengarang" value="<?php echo $data['pengarang']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" required>
                            <option value="Fiksi" <?php if($data['kategori'] == 'Fiksi') echo 'selected'; ?>>Fiksi</option>
                            <option value="Edukasi" <?php if($data['kategori'] == 'Edukasi') echo 'selected'; ?>>Edukasi</option>
                            <option value="Teknologi" <?php if($data['kategori'] == 'Teknologi') echo 'selected'; ?>>Teknologi</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Cover Saat Ini</label><br>
                    <img src="../assets/img/<?php echo $data['cover']; ?>" width="100" style="border-radius: 8px; margin-bottom: 10px;">
                    <input type="file" name="cover" accept="image/*">
                    <small style="color: #636e72;">*Biarkan kosong jika tidak ingin mengganti cover.</small>
                </div>

                <div class="form-group">
                    <label>Sinopsis</label>
                    <textarea name="sinopsis" rows="4"><?php echo $data['sinopsis']; ?></textarea>
                </div>

                <div class="btn-group">
                    <button type="submit" name="update" class="btn" style="background: var(--primary); color: white; flex: 2;">Update Buku</button>
                    <a href="dashboard.php" class="btn" style="background: #eee; color: #636e72; flex: 1; text-align: center; text-decoration: none;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>