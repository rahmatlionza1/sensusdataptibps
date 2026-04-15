<?php				
include '../layout/header.php'; 
include '../koneksi.php'; 

$id = $_GET['id'];
$datas = mysqli_query($koneksi, "DELETE FROM admin WHERE id = '$id'") or die(mysqli_error($koneksi));

echo "<script>alert('Data berhasil dihapus.'); window.location='pass.php';</script>";
?>
