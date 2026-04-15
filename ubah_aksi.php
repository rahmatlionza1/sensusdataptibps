<?php
include 'koneksi.php';

// Validasi input
if(isset($_POST['password_baru']) && !empty($_POST['password_baru'])){
    $password_baru = $_POST['password_baru'];

    // Menggunakan password_hash untuk hashing password
    $hashed_password = password_hash($password_baru, PASSWORD_BCRYPT);

    // Melakukan update password yang sudah di-hash
    mysqli_query($koneksi, "UPDATE admin SET password='$hashed_password'");

    // Redirect dengan pesan sukses
    header("location:ubah_pass.php?pesan=oke");
} else {
    // Redirect dengan pesan error
    header("location:ubah_pass.php?pesan=gagal");
}
?>
