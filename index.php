<?php
session_start();
// SETTING WAKTU REAL-TIME WITA
date_default_timezone_set('Asia/Makassar');

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php'; 

$nama_user = $_SESSION['username'];
$id_user   = $_SESSION['id_user'];

$list_surat = ["Al-Fatihah", "Al-Baqarah", "Ali 'Imran", "An-Nisa'", "Al-Ma'idah", "Al-An'am", "Al-A'raf", "Al-Anfal", "At-Taubah", "Yunus", "Hud", "Yusuf", "Ar-Ra'd", "Ibrahim", "Al-Hijr", "An-Nahl", "Al-Isra'", "Al-Kahf", "Maryam", "Ta-Ha", "Al-Anbiya'", "Al-Hajj", "Al-Mu'minun", "An-Nur", "Al-Furqan", "Asy-Syu'ara'", "An-Naml", "Al-Qasas", "Al-'Ankabut", "Ar-Rum", "Luqman", "As-Sajdah", "Al-Ahzab", "Saba'", "Fatir", "Ya-Sin", "As-Saffat", "Sad", "Az-Zumar", "Ghafir", "Fussilat", "Asy-Syura", "Az-Zukhruf", "Ad-Dukhan", "Al-Jasiyah", "Al-Ahqaf", "Muhammad", "Al-Fath", "Al-Hujurat", "Qaf", "Az-Zariyat", "At-Tur", "An-Najm", "Al-Qamar", "Ar-Rahman", "Al-Waqi'ah", "Al-Hadid", "Al-Mujadilah", "Al-Hasyr", "Al-Mumtahanah", "As-Saff", "Al-Jumu'ah", "Al-Munafiqun", "At-Taghabun", "At-Talaq", "At-Tahrim", "Al-Mulk", "Al-Qalam", "Al-Haqqah", "Al-Ma'arij", "Nuh", "Al-Jinn", "Al-Muzzammil", "Al-Muddassir", "Al-Qiyamah", "Al-Insan", "Al-Mursalat", "An-Naba'", "An-Nazi'at", "'Abasa", "At-Takwir", "Al-Infitar", "Al-Mutaffifin", "Al-Insyiqaq", "Al-Buruj", "At-Tariq", "Al-A'la", "Al-Ghasyiyah", "Al-Fajr", "Al-Balad", "Asy-Syams", "Al-Lail", "Ad-Duha", "Asy-Syarh", "At-Tin", "Al-'Alaq", "Al-Qadr", "Al-Bayyinah", "Az-Zalzalah", "Al-'Adiyat", "Al-Qari'ah", "At-Takasur", "Al-'Asr", "Al-Humazah", "Al-Fil", "Quraisy", "Al-Ma'un", "Al-Kausar", "Al-Kafirun", "An-Nasr", "Al-Lahab", "Al-Ikhlas", "Al-Falaq", "An-Nas"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Kontrol Ramadhan - WITA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        :root { --primary: #1a4d2e; --secondary: #2ecc71; --bg: #f8fafc; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); color: #1e293b; }
        .header-box { background: var(--primary); color: white; border-radius: 0 0 30px 30px; padding: 40px 20px; margin-bottom: 30px; }
        .stat-card { background: white; border-radius: 20px; padding: 25px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.03); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .btn-custom { background: var(--primary); color: white; border-radius: 12px; font-weight: 600; padding: 10px; border: none; width: 100%; }
        .group-header { background: #edf2ee; color: var(--primary); font-weight: 700; padding: 12px 15px; border-radius: 10px; margin-top: 25px; display: flex; justify-content: space-between; }
        .icon-circle { width: 50px; height: 50px; background: #f0fdf4; color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 15px; }
        .card-log { border: 1px solid #e2e8f0; border-radius: 15px; background: #fff; height: 100%; }
        .log-item { border-bottom: 1px solid #f1f5f9; padding: 10px 0; }
        .log-item:last-child { border-bottom: none; }
    </style>
</head>
<body>

<div class="header-box shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-0 text-white">Assalamu'alaikum, <?= htmlspecialchars($nama_user); ?>!</h3>
            <p class="opacity-75 mb-0 small text-white">Waktu WITA: <b><?= date('H:i'); ?></b></p>
        </div>
        <button onclick="konfirmasiLogout()" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm">
            <i class="bi bi-box-arrow-right me-1"></i> Keluar
        </button>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4 mb-5 text-center">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-circle mx-auto"><i class="bi bi-book"></i></div>
                <h6 class="fw-bold">Tadarus</h6>
                <button class="btn btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#modalTadarus">Input Data</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-circle mx-auto"><i class="bi bi-calendar-check"></i></div>
                <h6 class="fw-bold">Sholat</h6>
                <button class="btn btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#modalSholat">Ceklis Data</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-circle mx-auto"><i class="bi bi-mic"></i></div>
                <h6 class="fw-bold">Kultum</h6>
                <button class="btn btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#modalKultum">Catat Kultum</button>
            </div>
        </div>
    </div>

    <h5 class="fw-bold mb-4"><i class="bi bi-clock-history me-2"></i>Riwayat Ibadah Harian</h5>
    
    <?php
    $q_tadarus = "SELECT id_tadarus as id, tanggal, 'Tadarus' as tipe, surat as detail, CONCAT('Juz ', juz, ' (Ayat ', ayat_awal, '-', ayat_akhir, ')') as info, juz as v1, surat as v2, ayat_awal as v3, ayat_akhir as v4 FROM tabel_tadarus WHERE id_user = '$id_user'";
    $q_sholat = "SELECT id_sholat as id, tanggal, 'Sholat' as tipe, nama_sholat as detail, CONCAT(jenis_sholat, ' (', jumlah_rakaat, ' Rakaat)') as info, jumlah_rakaat as v1, nama_sholat as v2, jenis_sholat as v3, '' as v4 FROM tabel_sholat WHERE id_user = '$id_user'";
    $q_kultum = "SELECT id_kultum as id, tanggal, 'Kultum' as tipe, judul_kultum as detail, ringkasan as info, judul_kultum as v1, ringkasan as v2, '' as v3, '' as v4 FROM tabel_kultum WHERE id_user = '$id_user'";
    
    $sql = "($q_tadarus) UNION ($q_sholat) UNION ($q_kultum) ORDER BY tanggal DESC";
    $res = mysqli_query($conn, $sql);

    $data_harian = [];
    while($row = mysqli_fetch_assoc($res)) {
        $tgl_key = date('Y-m-d', strtotime($row['tanggal']));
        $data_harian[$tgl_key][$row['tipe']][] = $row;
    }

    if(empty($data_harian)) : ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <p class="text-muted mb-0">Belum ada aktivitas ibadah tercatat.</p>
        </div>
    <?php else :
        foreach($data_harian as $tgl => $kategori):
            $day = date('D', strtotime($tgl));
            $days_ind = ['Sun'=>'Minggu','Mon'=>'Senin','Tue'=>'Selasa','Wed'=>'Rabu','Thu'=>'Kamis','Fri'=>'Jumat','Sat'=>'Sabtu'];
    ?>
        <div class="group-header mb-3">
            <span><?= $days_ind[$day].", ".date('d M Y', strtotime($tgl)); ?></span>
        </div>

        <div class="row g-3 mb-5">
            <div class="col-lg-4">
                <div class="card-log p-3 shadow-sm">
                    <h6 class="fw-bold text-success mb-3"><i class="bi bi-book-half me-2"></i>Tadarus</h6>
                    <?php if(isset($kategori['Tadarus'])): foreach($kategori['Tadarus'] as $i): ?>
                        <div class="log-item d-flex justify-content-between align-items-center">
                            <div class="small">
                                <b class="d-block"><?= $i['v2']; ?></b>
                                <span class="text-muted small"><?= $i['info']; ?></span>
                            </div>
                            <div class="btn-group">
                                <button class="btn btn-sm text-primary p-1" data-bs-toggle="modal" data-bs-target="#editTadarus<?= $i['id']; ?>"><i class="bi bi-pencil-square"></i></button>
                                <button class="btn btn-sm text-danger p-1" onclick="hapusData(<?= $i['id']; ?>, 'Tadarus')"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>

                        <div class="modal fade" id="editTadarus<?= $i['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0">
                                    <div class="modal-header"><b>Edit Tadarus</b><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <form id="fEditT<?= $i['id']; ?>" action="proses_tadarus.php" method="POST">
                                        <input type="hidden" name="id_tadarus" value="<?= $i['id']; ?>">
                                        <div class="modal-body">
                                            <select name="surat" class="form-select mb-2"><?php foreach($list_surat as $s) echo "<option value='$s' ".($i['v2']==$s?'selected':'').">$s</option>"; ?></select>
                                            <div class="row"><div class="col-6"><input type="number" name="ayat_awal" class="form-control" value="<?= $i['v3']; ?>"></div><div class="col-6"><input type="number" name="ayat_akhir" class="form-control" value="<?= $i['v4']; ?>"></div></div>
                                        </div>
                                        <div class="modal-footer border-0"><button type="button" onclick="konfirmasiValidasi('fEditT<?= $i['id']; ?>', 'edit_tadarus')" class="btn btn-custom">Update</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: echo "<p class='text-muted small italic'>Kosong</p>"; endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-log p-3 shadow-sm">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-check2-square me-2"></i>Sholat</h6>
                    <?php if(isset($kategori['Sholat'])): foreach($kategori['Sholat'] as $i): ?>
                        <div class="log-item d-flex justify-content-between align-items-center">
                            <div class="small">
                                <b class="d-block"><?= $i['v2']; ?> (<?= $i['v1']; ?> Rkt)</b>
                                <span class="badge bg-light text-primary border" style="font-size:0.7rem"><?= $i['v3']; ?></span>
                            </div>
                            <div class="btn-group">
                                <button class="btn btn-sm text-primary p-1" data-bs-toggle="modal" data-bs-target="#editSholat<?= $i['id']; ?>"><i class="bi bi-pencil-square"></i></button>
                                <button class="btn btn-sm text-danger p-1" onclick="hapusData(<?= $i['id']; ?>, 'Sholat')"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>

                        <div class="modal fade" id="editSholat<?= $i['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0">
                                    <div class="modal-header"><b>Edit Sholat</b><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <form id="fEditS<?= $i['id']; ?>" action="proses_sholat.php" method="POST">
                                        <input type="hidden" name="id_sholat" value="<?= $i['id']; ?>">
                                        <div class="modal-body">
                                            <input type="text" name="nama_sholat" class="form-control mb-2" value="<?= $i['v2']; ?>">
                                            <input type="number" name="jumlah_rakaat" class="form-control" value="<?= $i['v1']; ?>">
                                        </div>
                                        <div class="modal-footer border-0"><button type="button" onclick="konfirmasiValidasi('fEditS<?= $i['id']; ?>', 'edit_sholat')" class="btn btn-custom">Update</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: echo "<p class='text-muted small italic'>Kosong</p>"; endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-log p-3 shadow-sm">
                    <h6 class="fw-bold text-warning mb-3"><i class="bi bi-megaphone me-2"></i>Kultum</h6>
                    <?php if(isset($kategori['Kultum'])): foreach($kategori['Kultum'] as $i): ?>
                        <div class="log-item d-flex justify-content-between align-items-center">
                            <div class="small w-75">
                                <b class="d-block text-truncate"><?= $i['v1']; ?></b>
                                <span class="text-muted small d-block text-truncate"><?= $i['info']; ?></span>
                            </div>
                            <div class="btn-group">
                                <button class="btn btn-sm text-primary p-1" data-bs-toggle="modal" data-bs-target="#editKultum<?= $i['id']; ?>"><i class="bi bi-pencil-square"></i></button>
                                <button class="btn btn-sm text-danger p-1" onclick="hapusData(<?= $i['id']; ?>, 'Kultum')"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>

                        <div class="modal fade" id="editKultum<?= $i['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0">
                                    <div class="modal-header"><b>Edit Kultum</b><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <form id="fEditK<?= $i['id']; ?>" action="proses_kultum.php" method="POST">
                                        <input type="hidden" name="id_kultum" value="<?= $i['id']; ?>">
                                        <div class="modal-body">
                                            <input type="text" name="judul_kultum" class="form-control mb-2" value="<?= $i['v1']; ?>">
                                            <textarea name="ringkasan" class="form-control" rows="3"><?= $i['v2']; ?></textarea>
                                        </div>
                                        <div class="modal-footer border-0"><button type="button" onclick="konfirmasiValidasi('fEditK<?= $i['id']; ?>', 'edit_kultum')" class="btn btn-custom">Update</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: echo "<p class='text-muted small italic'>Kosong</p>"; endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>

<div class="modal fade" id="modalTadarus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0"><b>Input Tadarus</b><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form id="formTadarus" action="proses_tadarus.php" method="POST">
                <div class="modal-body">
                    <select name="juz" class="form-select mb-2" required><?php for($j=1;$j<=30;$j++) echo "<option value='$j'>Juz $j</option>"; ?></select>
                    <select name="surat" class="form-select mb-2" required><option value="">Pilih Surat</option><?php foreach($list_surat as $s) echo "<option value='$s'>$s</option>"; ?></select>
                    <div class="row"><div class="col-6"><input type="number" name="ayat_awal" class="form-control" placeholder="Ayat Awal" required></div><div class="col-6"><input type="number" name="ayat_akhir" class="form-control" placeholder="Ayat Akhir" required></div></div>
                </div>
                <div class="modal-footer border-0 pt-0"><button type="button" onclick="konfirmasiValidasi('formTadarus', 'simpan_tadarus')" class="btn btn-custom">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSholat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0"><b>Ceklis Sholat</b><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form id="formSholat" action="proses_sholat.php" method="POST">
                <div class="modal-body">
                    <select name="jenis_sholat" class="form-select mb-2" id="jS" onchange="upS()" required><option value="Sholat Wajib">Wajib</option><option value="Tarawih">Tarawih/Sunnah</option></select>
                    <select name="nama_sholat" class="form-select mb-2" id="nS" required><option value="Subuh">Subuh</option><option value="Dzuhur">Dzuhur</option><option value="Ashar">Ashar</option><option value="Maghrib">Maghrib</option><option value="Isya">Isya</option></select>
                    <input type="number" name="jumlah_rakaat" id="rS" class="form-control" value="2" required>
                </div>
                <div class="modal-footer border-0 pt-0"><button type="button" onclick="konfirmasiValidasi('formSholat', 'simpan_sholat')" class="btn btn-custom">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKultum" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0"><b>Catat Kultum</b><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form id="formKultum" action="proses_kultum.php" method="POST">
                <div class="modal-body">
                    <input type="text" name="judul_kultum" class="form-control mb-2" placeholder="Judul Kultum" required>
                    <textarea name="ringkasan" class="form-control" rows="4" placeholder="Ringkasan Kultum" required></textarea>
                </div>
                <div class="modal-footer border-0 pt-0"><button type="button" onclick="konfirmasiValidasi('formKultum', 'simpan_kultum')" class="btn btn-custom">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiValidasi(formId, submitName) {
        const form = document.getElementById(formId);
        if (!form.checkValidity()) { form.reportValidity(); return; }
        Swal.fire({
            title: 'Simpan Data?', icon: 'question', showCancelButton: true,
            confirmButtonColor: '#1a4d2e', confirmButtonText: 'Ya, Simpan'
        }).then((result) => {
            if (result.isConfirmed) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden'; hiddenInput.name = submitName;
                form.appendChild(hiddenInput); form.submit();
            }
        });
    }

    function hapusData(id, tipe) {
        Swal.fire({
            title: 'Hapus data ini?', icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus'
        }).then((r) => {
            if (r.isConfirmed) {
                if(tipe === 'Tadarus') window.location.href = `proses_tadarus.php?hapus=${id}`;
                else if(tipe === 'Sholat') window.location.href = `proses_sholat.php?hapus_sholat=${id}`;
                else window.location.href = `proses_kultum.php?hapus_kultum=${id}`;
            }
        });
    }

    function konfirmasiLogout() {
        Swal.fire({
            title: 'Ingin Keluar?', icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', confirmButtonText: 'Logout'
        }).then((result) => { if (result.isConfirmed) window.location.href = 'logout.php'; });
    }

    function upS() {
        const j = document.getElementById('jS').value; const n = document.getElementById('nS'); const r = document.getElementById('rS');
        if(j === 'Tarawih') { n.innerHTML = '<option value="Tarawih">Tarawih</option><option value="Witir">Witir</option><option value="Tahajjud">Tahajjud</option>'; r.value = 8; }
        else { n.innerHTML = '<option value="Subuh">Subuh</option><option value="Dzuhur">Dzuhur</option><option value="Ashar">Ashar</option><option value="Maghrib">Maghrib</option><option value="Isya">Isya</option>'; r.value = 2; }
    }

    const urlP = new URLSearchParams(window.location.search);
    if(urlP.get('status') === 'success') Swal.fire({icon:'success', title:'Berhasil!', timer:1500, showConfirmButton:false});
    if(urlP.get('status') === 'deleted') Swal.fire({icon:'success', title:'Data Dihapus!', timer:1500, showConfirmButton:false});
</script>
</body>
</html>