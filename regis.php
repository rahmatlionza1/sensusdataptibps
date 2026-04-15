<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="assets1/css/bootstrap.css">
    <script type="text/javascript" src="assets1/js/jquery.js"></script>
    <script type="text/javascript" src="assets1/js/bootstrap.js"></script>
</head>

<body style="background-color: #99ccff;">
    <br/><br/>
    <center><h2>Registrasi Pengguna</h2></center>
    <br/><br/>
    
    <div class="container">
        <div class="col-md-4 col-md-offset-4">
            <?php 
            if(isset($_GET['pesan'])) {
                if($_GET['pesan'] == "berhasil") {
                    echo "<div class='alert alert-success'>Registrasi berhasil! Silakan login.</div>";
                } else if($_GET['pesan'] == "gagal") {
                    echo "<div class='alert alert-danger'>Registrasi gagal! Username sudah terdaftar.</div>";
                }else if($_GET['pesan'] == "pass_short") {
                    echo "<div class='alert alert-danger'>Password harus minimal 8 karakter!</div>";
                }else if ($_GET['pesan'] == "password_mismatch") {
                    echo "<div class='alert alert-danger'>Password dan konfirmasi password tidak cocok!</div>";
                }
            }
            ?>          

            <form action="regis_aksi.php" method="post">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Masukkan username" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan password" required minlength="8">
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input type="password" class="form-control" name="confirm_password" placeholder="Konfirmasi password" required>
                        </div>
                        <input type="submit" class="btn btn-primary btn-block" value="Daftar">
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
