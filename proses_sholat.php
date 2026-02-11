<?php
session_start();
date_default_timezone_set('Asia/Makassar');

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

// SIMPAN DATA
if (isset($_POST['simpan_sholat'])) {
    $id_user       = $_SESSION['id_user'];
    $jenis_sholat  = $_POST['jenis_sholat'];
    $nama_sholat   = $_POST['nama_sholat'];
    $jumlah_rakaat = $_POST['jumlah_rakaat'];
    $tanggal       = date('Y-m-d H:i:s');

    $q = "INSERT INTO tabel_sholat (id_user, jenis_sholat, nama_sholat, jumlah_rakaat, tanggal) 
          VALUES ('$id_user', '$jenis_sholat', '$nama_sholat', '$jumlah_rakaat', '$tanggal')";
    
    if(mysqli_query($conn, $q)) header("Location: index.php?status=success");
    else header("Location: index.php?status=error");
}

// EDIT DATA
if (isset($_POST['edit_sholat'])) {
    $id_sholat     = $_POST['id_sholat'];
    $jenis_sholat  = $_POST['jenis_sholat'];
    $nama_sholat   = $_POST['nama_sholat'];
    $jumlah_rakaat = $_POST['jumlah_rakaat'];

    $q = "UPDATE tabel_sholat SET jenis_sholat='$jenis_sholat', nama_sholat='$nama_sholat', jumlah_rakaat='$jumlah_rakaat' 
          WHERE id_sholat='$id_sholat'";
    
    if(mysqli_query($conn, $q)) header("Location: index.php?status=success");
    else header("Location: index.php?status=error");
}

// HAPUS DATA
if (isset($_GET['hapus_sholat'])) {
    $id = $_GET['hapus_sholat'];
    $q = "DELETE FROM tabel_sholat WHERE id_sholat='$id'";
    if(mysqli_query($conn, $q)) header("Location: index.php?status=deleted");
    else header("Location: index.php?status=error");
}
?>