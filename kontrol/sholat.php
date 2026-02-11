<?php include '../config/koneksi.php'; ?>
<link rel="stylesheet" href="../assets/style.css">
<div class="card">
<h2>Kontrol Sholat</h2>
<form method="post">
<input name="santri" placeholder="ID Santri">
<select name="jenis">
<option>Subuh</option><option>Zuhur</option><option>Ashar</option>
<option>Magrib</option><option>Isya</option><option>Tarawih</option>
</select>
<button>Simpan</button>
</form>
</div>
