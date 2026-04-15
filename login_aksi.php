<?php
session_start();
include 'koneksi.php';  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        // Perbandingan langsung tanpa password_verify()
        if ($password === $row['password']) {
            if ($row['role'] == 0) {
                $_SESSION['admin'] = $username;  
                $_SESSION['status'] = "login";   
                header("Location: admin/index.php");
                exit();
            } else if ($row['role'] == 1) {
                $_SESSION['user'] = $username;   
                $_SESSION['status'] = "login";  
                header("Location: user_index.php");
                exit();
            }
        } else {
            header("Location: login.php?pesan=gagal"); 
            exit();
        }
    } else {
        header("Location: login.php?pesan=gagal"); 
        exit();
    }
}
?>
