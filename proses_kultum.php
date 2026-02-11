<?php
session_start();
date_default_timezone_set('Asia/Makassar'); // SET WITA

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

// SIMPAN KULTUM
if (isset($_POST['simpan_kultum'])) {
    $id_user      = $_SESSION['id_user'];
    $judul        = mysqli_real_escape_string($conn, $_POST['judul_kultum']);
    $ringkasan    = mysqli_real_escape_string($conn, $_POST['ringkasan']);
    $tanggal      = date('Y-m-d H:i:s');

    $q = "INSERT INTO tabel_kultum (id_user, judul_kultum, ringkasan, tanggal) VALUES ('$id_user', '$judul', '$ringkasan', '$tanggal')";
    if(mysqli_query($conn, $q)) header("Location: index.php?status=success");
    else header("Location: index.php?status=error");
}

// EDIT KULTUM
if (isset($_POST['edit_kultum'])) {
    $id_kultum    = $_POST['id_kultum'];
    $judul        = mysqli_real_escape_string($conn, $_POST['judul_kultum']);
    $ringkasan    = mysqli_real_escape_string($conn, $_POST['ringkasan']);

    $q = "UPDATE tabel_kultum SET judul_kultum='$judul', ringkasan='$ringkasan' WHERE id_kultum='$id_kultum'";
    if(mysqli_query($conn, $q)) header("Location: index.php?status=success");
    else header("Location: index.php?status=error");
}

// HAPUS KULTUM
if (isset($_GET['hapus_kultum'])) {
    $id = $_GET['hapus_kultum'];
    $q = "DELETE FROM tabel_kultum WHERE id_kultum='$id'";
    if(mysqli_query($conn, $q)) header("Location: index.php?status=deleted");
    else header("Location: index.php?status=error");
}
?>