<?php				
include '../layout/header.php'; // menghubungkan ke file header
include '../koneksi.php'; // menghubungkan ke file koneksi untuk ke database

$id = $_GET['id']; 


$datas = mysqli_query($koneksi, "DELETE FROM printer WHERE id = '$id'") or die(mysqli_error($koneksi));

// alert dan redirect ke index.php
echo "<script>alert('Data berhasil dihapus.'); window.location='index.php';</script>";
?>
