<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}


// 1. Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php"); exit;
}

$id_santri = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Ambil Info Santri
$res_user = mysqli_query($conn, "SELECT users.username, santri.nama_santri, santri.kelas 
                                 FROM users 
                                 JOIN santri ON users.id_user = santri.id_user 
                                 WHERE users.id_user = '$id_santri'");
$data_user = mysqli_fetch_assoc($res_user);

if (!$data_user) {
    echo "<script>alert('Data tidak ditemukan'); window.location='admin.php';</script>"; exit;
}

// 3. Query Gabungan Berdasarkan Gambar Database Anda
$q = "(SELECT tanggal, 'Tadarus' as tipe, surat as detail, 
              CONCAT('Juz ', juz, ' (Ayat ', ayat_awal, '-', ayat_akhir, ')') as info, 
              '' as sub_detail 
       FROM tabel_tadarus WHERE id_user = '$id_santri')
      UNION 
      (SELECT tanggal, 'Sholat' as tipe, nama_sholat as detail, 
              jenis_sholat as info, 
              CONCAT(jumlah_rakaat, ' Rakaat') as sub_detail 
       FROM tabel_sholat WHERE id_user = '$id_santri')
      UNION 
      (SELECT tanggal, 'Kultum' as tipe, judul_kultum as detail, 
              'Ringkasan Kultum' as info, 
              ringkasan as sub_detail 
       FROM tabel_kultum WHERE id_user = '$id_santri')
      ORDER BY tanggal DESC";

$res_kegiatan = mysqli_query($conn, $q);

$data_harian = [];
while($row = mysqli_fetch_assoc($res_kegiatan)) {
    $tgl = date('Y-m-d', strtotime($row['tanggal']));
    $data_harian[$tgl][$row['tipe']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan <?= htmlspecialchars($data_user['nama_santri']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        :root { --primary: #1a4d2e; --bg: #f8fafc; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); color: #334155; }
        .header-nav { background: white; border-bottom: 1px solid #e2e8f0; padding: 15px 0; position: sticky; top: 0; z-index: 1000; }
        .profile-card { background: var(--primary); color: white; border-radius: 20px; padding: 25px; margin-bottom: 30px; box-shadow: 0 10px 20px rgba(26,77,46,0.1); }
        .date-divider { display: flex; align-items: center; margin: 40px 0 20px; }
        .date-divider h5 { background: #e2e8f0; padding: 8px 20px; border-radius: 50px; font-size: 0.9rem; font-weight: 700; margin: 0; color: #475569; }
        .date-divider .line { flex-grow: 1; height: 1px; background: #e2e8f0; margin-left: 15px; }
        .report-card { background: white; border-radius: 18px; padding: 20px; height: 100%; border: 1px solid #f1f5f9; transition: 0.3s; }
        .report-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .item-box { background: #fbfcfd; border-radius: 12px; padding: 12px; margin-bottom: 10px; border-left: 4px solid #e2e8f0; }
        .badge-custom { font-size: 0.7rem; padding: 3px 8px; border-radius: 5px; float: right; font-weight: 600; }
    </style>
</head>
<body>

<div class="header-nav shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="admin.php" class="btn btn-light rounded-pill px-3 fw-bold btn-sm">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
        <span class="fw-bold text-muted small">Detail Monitoring Ibadah</span>
        <div style="width: 80px;"></div>
    </div>
</div>

<div class="container py-4">
    <div class="profile-card">
        <div class="row align-items-center">
            <div class="col-auto">
                <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="bi bi-person-fill fs-2 text-success"></i>
                </div>
            </div>
            <div class="col">
                <h4 class="fw-bold mb-0"><?= htmlspecialchars($data_user['nama_santri']); ?></h4>
                <p class="mb-0 opacity-75">Kelas: <?= htmlspecialchars($data_user['kelas']); ?> | Username: @<?= htmlspecialchars($data_user['username']); ?></p>
            </div>
        </div>
    </div>

    <?php if(empty($data_harian)): ?>
        <div class="text-center py-5">
            <i class="bi bi-journal-x fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">Belum ada data inputan.</h5>
        </div>
    <?php else: foreach($data_harian as $tgl => $kategori): ?>
        
        <div class="date-divider">
            <h5><i class="bi bi-calendar3 me-2"></i><?= date('d F Y', strtotime($tgl)); ?></h5>
            <div class="line"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="report-card">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-book-half text-success fs-4 me-2"></i>
                        <h6 class="fw-bold mb-0">Tadarus</h6>
                    </div>
                    <?php if(isset($kategori['Tadarus'])): foreach($kategori['Tadarus'] as $i): ?>
                        <div class="item-box border-success">
                            <div class="fw-bold text-dark"><?= $i['detail']; ?></div>
                            <small class="text-muted"><?= $i['info']; ?></small>
                        </div>
                    <?php endforeach; else: echo "<small class='text-muted'>Tidak ada data</small>"; endif; ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-moon-stars-fill text-primary fs-4 me-2"></i>
                        <h6 class="fw-bold mb-0">Sholat</h6>
                    </div>
                    <?php if(isset($kategori['Sholat'])): foreach($kategori['Sholat'] as $i): ?>
                        <div class="item-box border-primary">
                            <span class="badge-custom bg-primary bg-opacity-10 text-primary"><?= $i['info']; ?></span>
                            <div class="fw-bold text-dark"><?= $i['detail']; ?></div>
                            <small class="text-primary fw-bold"><?= $i['sub_detail']; ?></small>
                        </div>
                    <?php endforeach; else: echo "<small class='text-muted'>Tidak ada data</small>"; endif; ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-mic-fill text-warning fs-4 me-2"></i>
                        <h6 class="fw-bold mb-0 text-dark">Kultum</h6>
                    </div>
                    <?php if(isset($kategori['Kultum'])): foreach($kategori['Kultum'] as $i): ?>
                        <div class="item-box border-warning">
                            <div class="fw-bold text-dark"><?= $i['detail']; ?></div>
                            <div class="mt-2 p-2 rounded bg-light" style="font-size: 0.8rem; font-style: italic; color: #475569;">
                                "<?= nl2br(htmlspecialchars($i['sub_detail'])); ?>"
                            </div>
                        </div>
                    <?php endforeach; else: echo "<small class='text-muted'>Tidak ada data</small>"; endif; ?>
                </div>
            </div>
        </div>

    <?php endforeach; endif; ?>
</div>

<footer class="text-center py-5 text-muted small">
    &copy; 2026 Buku Kontrol Ramadhan Digital
</footer>

</body>
</html>