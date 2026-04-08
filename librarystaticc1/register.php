<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Digital</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="login-box">
        <h2>Buat Akun</h2>
        <p>Bergabunglah dengan ribuan pembaca lainnya</p>

        <form action="proses_register.php" method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Contoh: Budi Sudarsono" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Buat username unik" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Min. 8 karakter" required>
            </div>

            <button type="submit" class="btn-pro">Daftar Sekarang</button>
        </form>

        <div class="auth-footer">
            Sudah ada akun? <a href="index.php">Login di sini</a>
        </div>
    </div>

</body>
</html>