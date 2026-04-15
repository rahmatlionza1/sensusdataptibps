<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-header">
        TAMBAH AKUN ADMIN
    </div>
    <div class="card-body">
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <div class="mt-2 col">
                <label>Username</label>
                <input type="text" name="username" required class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Password</label>
                <input type="text" name="password" required minlength="8" class="form-control" placeholder="Minimal 8 karakter">
            </div>
            <div class="mt-2 col">
                <label>Status</label>
                <select name="role" required class="form-control">
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Simpan</button>
        </form>

        <?php
        include('../koneksi.php');

        if (isset($_POST['submit'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $role = $_POST['role'];
            
            // Validasi panjang password minimal 8 karakter
            if (strlen($password) < 8) {
                echo "<script>alert('Password harus terdiri dari minimal 8 karakter.');</script>";
            } else {
                $datas = mysqli_query($koneksi, "INSERT INTO admin (username, password, role) 
                VALUES('$username', '$password', '$role')") or die(mysqli_error($koneksi));

                echo "<script>alert('Data berhasil disimpan.'); window.location='pass.php';</script>";
            }
        }
        ?>
    </div>
</div>
<?php
include('../layout/footer.php');
?>
