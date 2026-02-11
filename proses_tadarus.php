<?php
session_start();
date_default_timezone_set('Asia/Makassar');

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

// LOGIKA TAMBAH
if (isset($_POST['simpan_tadarus'])) {
    $id_user = $_SESSION['id_user'];
    $juz = $_POST['juz'];
    $surat = $_POST['surat'];
    $ayat_awal = $_POST['ayat_awal'];
    $ayat_akhir = $_POST['ayat_akhir'];
    $tanggal = date('Y-m-d H:i:s');

    $q = "INSERT INTO tabel_tadarus (id_user, juz, surat, ayat_awal, ayat_akhir, tanggal) VALUES ('$id_user','$juz','$surat','$ayat_awal','$ayat_akhir','$tanggal')";
    if(mysqli_query($conn, $q)) header("Location: index.php?status=success");
    else header("Location: index.php?status=error");
}

// LOGIKA EDIT
if (isset($_POST['edit_tadarus'])) {
    $id_tadarus = $_POST['id_tadarus'];
    $juz = $_POST['juz'];
    $surat = $_POST['surat'];
    $ayat_awal = $_POST['ayat_awal'];
    $ayat_akhir = $_POST['ayat_akhir'];

    $q = "UPDATE tabel_tadarus SET juz='$juz', surat='$surat', ayat_awal='$ayat_awal', ayat_akhir='$ayat_akhir' WHERE id_tadarus='$id_tadarus'";
    if(mysqli_query($conn, $q)) header("Location: index.php?status=success");
    else header("Location: index.php?status=error");
}

// LOGIKA HAPUS (via URL)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $q = "DELETE FROM tabel_tadarus WHERE id_tadarus='$id'";
    if(mysqli_query($conn, $q)) header("Location: index.php?status=deleted");
    else header("Location: index.php?status=error");
}
?>