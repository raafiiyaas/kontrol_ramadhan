<?php 
include 'config/koneksi.php'; 

// Proses Registrasi
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $role     = $_POST['role'];
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_santri']);
    $kelas    = mysqli_real_escape_string($conn, $_POST['kelas']);

    // Validasi Dasar
    if (empty($username) || empty($password) || empty($nama)) {
        $error = "Semua kolom wajib diisi!";
    } elseif ($password !== $confirm) {
        $error = "Konfirmasi password tidak sesuai!";
    } else {
        // Enkripsi Password (Keamanan)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Simpan ke tabel users
        $query_user = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')";
        if (mysqli_query($conn, $query_user)) {
            $id_user = mysqli_insert_id($conn);
            // Simpan ke tabel santri jika role adalah Santri
            if ($role == 'Santri') {
                mysqli_query($conn, "INSERT INTO santri (id_user, nama_santri, kelas) VALUES ('$id_user', '$nama', '$kelas')");
            }
            echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Buku Kontrol Ramadhan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');

        :root {
            --primary: #1a4d2e;
            --secondary: #2ecc71;
            --bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .brand-logo {
            color: var(--primary);
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #475569;
        }

        .form-control, .form-select {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(46, 204, 113, 0.1);
        }

        .btn-register {
            background-color: var(--primary);
            color: white;
            padding: 14px;
            border-radius: 12px;
            border: none;
            width: 100%;
            font-weight: 700;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-register:hover {
            background-color: #143d24;
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .login-link a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="brand-logo">
        <i class="bi bi-moon-stars-fill me-2"></i> DAFTAR AKUN
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger py-2 small"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-12">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_santri" class="form-control" placeholder="" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control" placeholder="">
            </div>
        </div>

        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="" required>

        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="confirm_password" class="form-control" placeholder="" required>


        <button type="submit" name="register" class="btn btn-register">Buat Akun Sekarang</button>
    </form>

    <div class="login-link">
        Sudah punya akun? <a href="login.php">Masuk di sini</a>
    </div>
</div>

</body>
</html>