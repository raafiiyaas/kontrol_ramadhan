<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php"); exit;
}

$query = "SELECT users.id_user, users.username, santri.nama_santri, santri.kelas 
          FROM users 
          JOIN santri ON users.id_user = santri.id_user 
          WHERE users.role = 'Santri' 
          ORDER BY santri.nama_santri ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Kontrol Ramadhan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        :root { --primary-green: #1a4d2e; --soft-bg: #f8fafc; }
        body { background-color: var(--soft-bg); font-family: 'Inter', sans-serif; color: #1e293b; }
        
        .header-section {
            background: var(--primary-green);
            color: white;
            padding: 50px 0 100px 0;
            border-radius: 0 0 40px 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .glass-btn-logout {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .glass-btn-logout:hover { background: #ef4444; border-color: #ef4444; color: white; transform: translateY(-2px); }

        .main-card {
            background: white;
            border: none;
            border-radius: 24px;
            margin-top: -60px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
            padding: 30px;
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            padding: 15px;
        }

        .table tbody td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; }

        .badge-kelas {
            background: #f1f5f9;
            color: #475569;
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
        }

        .btn-action {
            background: #22c55e;
            color: white;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
        }

        .btn-action:hover { background: #16a34a; box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3); color: white; }
    </style>
</head>
<body>

<div class="header-section">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Admin Panel</h2>
            <p class="mb-0 opacity-75">Monitoring Aktivitas Ramadhan Santri</p>
        </div>
        <button onclick="confirmLogout()" class="glass-btn-logout"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
    </div>
</div>

<div class="container">
    <div class="main-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Daftar Santri Terdaftar</h5>
            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold">Total: <?= mysqli_num_rows($result); ?> Santri</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th class="text-center">Kelas</th>
                        <th>Username</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td class="text-muted fw-bold"><?= $no++; ?></td>
                        <td><span class="fw-bold"><?= htmlspecialchars($row['nama_santri']); ?></span></td>
                        <td class="text-center"><span class="badge-kelas"><?= htmlspecialchars($row['kelas']); ?></span></td>
                        <td><span class="text-primary fw-semibold">@<?= htmlspecialchars($row['username']); ?></span></td>
                        <td class="text-center">
                            <a href="detail_santri.php?id=<?= $row['id_user']; ?>" class="btn btn-action btn-sm">
                                <i class="bi bi-graph-up-arrow me-2"></i>Pantau Laporan
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Konfirmasi Keluar',
            text: "Apakah Anda yakin ingin mengakhiri sesi admin?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1a4d2e',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText: 'Batal',
            bordercolor: 'none',
            borderRadius: '20px'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'logout.php';
            }
        })
    }
</script>
</body>
</html>