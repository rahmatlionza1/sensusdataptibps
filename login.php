<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="assets1/css/bootstrap.css">
    <script type="text/javascript" src="assets1/js/jquery.js"></script>
    <script type="text/javascript" src="assets1/js/bootstrap.js"></script>
    <title>Login Pengguna</title>
</head>

<body style="background-color: #99ccff;">
    <br/><br/>
    <center><h4 style="margin-bottom: 0px">SELAMAT DATANG DI <b>BADAN PUSAT SATATISTIK BANGKA</b></h4></center>
    <br/><br/>

    <div class="container">
        <div class="col-md-4 col-md-offset-4">
            <?php 
            session_start(); 
            
            if (isset($_SESSION['pesan'])) {
                echo "<div class='alert alert-success'>" . $_SESSION['pesan'] . "</div>";
                unset($_SESSION['pesan']); 
            }

            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<div class='alert alert-danger'>Username atau password salah!</div>";
                } else if($_GET['pesan'] == "logout"){
                    echo "<div class='alert alert-info'>Anda telah berhasil logout.</div>";
                } else if($_GET['pesan'] == "belum_login"){
                    echo "<div class='alert alert-danger'>Anda harus login untuk mengakses halaman.</div>";
                }
            }
            ?>
            <form action="login_aksi.php" method="post">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Masukkan username" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Login</button>

                        <div class="text-center" style="margin-top: 10px;">
                            <span>Belum punya akun?<a href="regis.php" class="btn btn-link">Daftar di sini!</a></span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
