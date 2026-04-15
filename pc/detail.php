<!DOCTYPE html>
<html lang="en">
<body>
<?php
    include('../koneksi.php'); 
    include('../layout/header1.php');

    if (session_status() === PHP_SESSION_NONE) {
        session_start(); 
    }

    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $id = mysqli_real_escape_string($koneksi, $_GET['id']); 

        $query = "SELECT * FROM pc WHERE id = '$id'";
        $result = mysqli_query($koneksi, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $t = mysqli_fetch_assoc($result);
        } else {
            echo "<p>Data tidak ditemukan.</p>";
            exit;
        }
    } else {
        echo "<p>ID tidak ditemukan.</p>";
        exit;
    }
?>

<div class="container">
    <div class="col-md-10 col-md-offset-1">
        <center><h2>DETAIL INFORMASI PERANGKAT PC</h2></center>
        <a href="cetak.php?id=<?php echo $id; ?>" target="_blank" class="btn btn-primary pull-right"><i class="glyphicon glyphicon-print"></i> CETAK</a>
        <br/>
        <br/>
        <table class="table">
            <tr>
                <th width="20%">Nama Penanggung Jawab</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['nama_pj']); ?></td>
            </tr>
            <tr>
                <th>Jabatan</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['jabatan']); ?></td>
            </tr>
            <tr>
                <th>Merk CPU</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['merk_cpu']); ?></td>
            </tr>
            <tr>
                <th>Serial Number CPU</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['sn_cpu']); ?></td>
            </tr>
            <tr>
                <th>Merk Monitor</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['merk_monitor']); ?></td>
            </tr>
            <tr>
                <th>Serial Number Monitor</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['sn_monitor']); ?></td>
            </tr>
            <tr>
                <th>OS</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['os']); ?></td>
            </tr>
            <tr>
                <th>Version</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['versi']); ?></td>
            </tr>
            <tr>
                <th>System Model</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['sm']); ?></td>
            </tr>
            <tr>
                <th>System Type</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['st']); ?></td>
            </tr>
            <tr>
                <th>RAM</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['ram']); ?></td>
            </tr>
            <tr>
                <th>Processor</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['processor']); ?></td>
            </tr>
            <tr>
                <th>Host Name</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['host_name']); ?></td>
            </tr>
            <tr>
                <th>Akun Microsoft</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['akun']); ?></td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['ket']); ?></td>
            </tr>
            <tr>
                <th>Kondisi</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['kondisi']); ?></td>
            </tr>
            <tr>
                <th>NUP</th>
                <th>:</th>
                <td><?php echo htmlspecialchars($t['nup']); ?></td>
            </tr>
            <tr>
                <th>Foto Spesifikasi</th>
                <td>:</td>
                <td>
                    <?php if (!empty($t['foto_spesifikasi'])): ?>
                        <img src="foto/<?php echo htmlspecialchars($t['foto_spesifikasi']); ?>" style="width: 200px;">
                    <?php else: ?>
                        Foto tidak tersedia
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        <br/>
    </div>
</div>

</body>
</html>
