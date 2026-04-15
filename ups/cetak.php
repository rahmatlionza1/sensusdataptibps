<!DOCTYPE html>
<html lang="en">
<head>
    <title>Cetak Informasi UPS</title>
</head>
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

    $query = "SELECT 
                ups.id, 
                ups.serial_monitor, 
                ups.merk, 
                ups.serial_number, 
                ups.kondisi, 
                ups.nup,
                ups.foto,
                IFNULL(pc.nama_pj, 'Data not available') AS nama_pj,
                IFNULL(pc.jabatan, 'Data not available') AS jabatan,
                IFNULL(pc.merk_monitor, 'Data not available') AS merk_monitor
            FROM ups 
            LEFT JOIN pc ON ups.serial_monitor = pc.sn_monitor
            WHERE ups.id = '$id'";

    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $t = mysqli_fetch_assoc($result);
        ?>
        <div class="container">
            <div class="col-md-10 col-md-offset-1">
                <center><h2>INFORMASI PERANGKAT UPS</h2></center>
                <table class="table">
                    <tr><th width="20%">Nama Penanggung Jawab</th><td>:</td><td><?php echo htmlspecialchars($t['nama_pj']); ?></td></tr>
                    <tr><th>Jabatan</th><td>:</td><td><?php echo htmlspecialchars($t['jabatan']); ?></td></tr>
                    <tr><th>Merk PC</th><td>:</td><td><?php echo htmlspecialchars($t['merk_monitor']); ?></td></tr>
                    <tr><th>Serial Number PC</th><td>:</td><td><?php echo htmlspecialchars($t['serial_monitor']); ?></td></tr>
                    <tr><th>Merk UPS</th><td>:</td><td><?php echo htmlspecialchars($t['merk']); ?></td></tr>
                    <tr><th>Serial Number</th><td>:</td><td><?php echo htmlspecialchars($t['serial_number']); ?></td></tr>
                    <tr><th>Kondisi</th><td>:</td><td><?php echo htmlspecialchars($t['kondisi']); ?></td></tr>
                    <tr><th>NUP</th><td>:</td><td><?php echo htmlspecialchars($t['nup']); ?></td></tr>
                    <tr>
                        <th>Foto Spesifikasi</th><td>:</td>
                        <td>
                            <?php if (!empty($t['foto'])): ?>
                                <img src="foto/<?php echo htmlspecialchars($t['foto']); ?>" style="width: 200px;">
                            <?php else: ?>
                                Foto tidak tersedia
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <script type="text/javascript">
            window.print();
        </script>
        <?php
    } else {
        echo "<p>Data tidak ditemukan.</p>";
    }
} else {
    echo "<p>ID tidak ditemukan.</p>";
}
?>

</body>
</html>
