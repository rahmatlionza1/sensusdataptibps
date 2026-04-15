<?php
session_start();
include 'koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($koneksi, $_POST['confirm_password']);

    if ($password !== $confirm_password) {
        $_SESSION['pesan'] = "Password dan konfirmasi password tidak cocok!";
        header("Location: regis.php");
        exit();
    }

    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);
    $row_count = mysqli_num_rows($result);

    if ($row_count > 0) {
        $_SESSION['pesan'] = "Registrasi gagal! Username sudah terdaftar.";
        header("Location: regis.php");
        exit();
    } else {
        $plain_password = $password; // Menyimpan password tanpa hashing

        $insert_query = "INSERT INTO admin (username, password, role) VALUES ('$username', '$plain_password', 1)";
        if (mysqli_query($koneksi, $insert_query)) {
            $_SESSION['pesan'] = "Registrasi berhasil! Silakan login.";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['pesan'] = "Registrasi gagal! Terjadi kesalahan.";
            header("Location: regis.php");
            exit();
        }
    }
}
?>
