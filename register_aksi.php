<?php
session_start();
include 'koneksi.php'; 

$username = $_POST['username'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    header("location:register.php?pesan=gagal");
    exit();
}

$query = mysqli_query($koneksi, "SELECT * FROM akun WHERE username='$username'");
$cek = mysqli_num_rows($query);

if ($cek > 0) {
    header("location:register.php?pesan=gagal");
} else {
    mysqli_query($koneksi, "INSERT INTO akun (username, password, role) VALUES ('$username', '$password', 1)"); 
    header("location:login.php?pesan=berhasil");
}
?>
