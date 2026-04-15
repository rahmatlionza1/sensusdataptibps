<?php
include('../layout/header1.php');
?>

<style>
        .aboutbg {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            margin: 20px auto;
            width: 200%; 
            max-width: 1500px; 
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .table-container {
            text-align: center;
        }

        .btn-container {
            text-align: right;
            margin-bottom: 20px;
        }
</style>


<div class="card mt-3">
    <div class="card-header" style="font-weight: bold; font-size: 20px;">
        INFORMASI AKUN & USER
    </div>
    <div class="btn-container">
    <a href="tambah_pass.php" class="btn btn-sm btn-info pull-right" style="margin: 25px;">Tambah</a>
    </div>
    <div class="aboutbg table-container">
        <table class="table table-bordered table-hover">
            <thead>
            <tr class="bg-primary text-light">
                <th>No</th>
                <th>Username</th>
                <th>Password</th>
                <th>Status</th>
                <th>Created at</th>
                <th>OPSI</th>
            </tr>
        </thead>
        <tbody>
        <?php
         include '../koneksi.php'; 
        $datas = mysqli_query($koneksi, "SELECT * FROM admin") or die(mysqli_error($koneksi));
        $no = 1; 
        if (mysqli_num_rows($datas) > 0) {
            while ($row = mysqli_fetch_assoc($datas)) {
                $role_text = ($row['role'] == 0) ? 'admin' : 'user';
        ?>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['password']); ?></td>
                    <td><?= $role_text; ?></td>
                    <td><?= htmlspecialchars($row['created_at']); ?></td>
                    <td>
                        <a href="delete_pass.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin hapus data ini?');">Hapus</a>
                    </td>
                </tr>
        <?php 
                $no++; 
            }
        } else { 
        ?>
            <tr>
                <td colspan="6">Data belum ada</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>  
    </div>
</div>
<?php
include('../layout/footer.php');
?>
