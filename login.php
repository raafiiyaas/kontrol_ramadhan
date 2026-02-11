<?php 
// 1. Memulai buffer output agar redirect header tidak error
ob_start();
session_start();

// 2. Koneksi ke database
include 'config/koneksi.php'; 

// Jika sudah login, langsung ke halaman masing-masing
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] === 'Admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$status = ""; 

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Ambil data user
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password
        if (password_verify($password, $row['password'])) {
            // Set Session
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role']; // Menyimpan role: Admin, Ustadz, atau Santri
            
            $status = "success"; 
        } else {
            $status = "error_password"; 
        }
    } else {
        $status = "error_user"; 
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Buku Kontrol Ramadhan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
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

        .login-card {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .brand-logo {
            color: var(--primary);
            font-size: 26px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 8px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #475569;
        }

        .form-control {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(46, 204, 113, 0.1);
            outline: none;
        }

        .btn-login {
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

        .btn-login:hover {
            background-color: #143d24;
            transform: translateY(-2px);
        }

        .reg-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .reg-link a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="login-card shadow">
    <div class="brand-logo">
        <i class="bi bi-moon-stars-fill me-2"></i> KONTROL RAMADHAN
    </div>
    <p class="text-center text-muted small mb-4">Silakan login untuk mengakses dashboard Anda</p>

    <form method="POST" action="">
        <div class="mb-1">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
        </div>
        <div class="mb-1">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" name="login" class="btn btn-login shadow-sm">Masuk Sekarang</button>
    </form>

    <div class="reg-link">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if($status == "success"): ?>
        Swal.fire({
            icon: 'success',
            title: 'Login Berhasil!',
            text: 'Selamat datang kembali, <?= $_SESSION['username']; ?>',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            // Redirect berdasarkan role yang disimpan di session
            <?php if($_SESSION['role'] === 'Admin'): ?>
                window.location.href = 'admin.php';
            <?php else: ?>
                window.location.href = 'index.php';
            <?php endif; ?>
        });
    <?php elseif($status == "error_password" || $status == "error_user"): ?>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: 'Username atau password salah!',
            confirmButtonColor: '#1a4d2e'
        });
    <?php endif; ?>
});
</script>

</body>
</html>
<?php 
// Mengakhiri buffer output
ob_end_flush(); 
?>