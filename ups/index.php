<?php
include('../layout/header1.php');
include '../koneksi.php';

$baik = mysqli_query($koneksi, "SELECT * FROM ups WHERE kondisi = 'Baik'");
$jumlah_baik = mysqli_num_rows($baik);

$rusak_ringan = mysqli_query($koneksi, "SELECT * FROM ups WHERE kondisi = 'Rusak Ringan'");
$jumlah_rusak_ringan = mysqli_num_rows($rusak_ringan);

$rusak_berat = mysqli_query($koneksi, "SELECT * FROM ups WHERE kondisi = 'Rusak Berat'");
$jumlah_rusak_berat = mysqli_num_rows($rusak_berat);
?>

<style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f0f0f0;
        color: #333;
        margin: 0;
        padding: 0;
        line-height: 1.5;
    }
    .dashboard-container, .card, .dashboard, .table-container {
        text-align: center;
        background: rgba(255, 255, 255, 0.9);
        padding: 20px;
        margin: 20px auto;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    .dashboard {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        max-width: 1200px;
    }
    .card {
        width: 250px;
        height: 150px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.2s, box-shadow 0.2s;
        margin: 10px;
    }
    .card:hover { transform: scale(1.05); box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2); }
    .bg-success { background-color: #d4edda; color: #155724; }
    .bg-warning { background-color: #fff3cd; color: #856404; }
    .bg-danger { background-color: #f8d7da; color: #721c24; }
</style>

<div class="dashboard-container">
    <h1>DAFTAR INFORMASI PERANGKAT UPS</h1>
    <div class="dashboard">
        <div class="card bg-success">
            <h5>KONDISI PERANGKAT BAIK</h5>
            <p><?= $jumlah_baik; ?></p>
        </div>
        <div class="card bg-warning">
            <h5>KONDISI PERANGKAT RUSAK RINGAN</h5>
            <p><?= $jumlah_rusak_ringan; ?></p>
        </div>
        <div class="card bg-danger">
            <h5>KONDISI PERANGKAT RUSAK BERAT</h5>
            <p><?= $jumlah_rusak_berat; ?></p>
        </div>
    </div>
</div>

<div class="dashboard-container">
    <div style="text-align: right; margin: 20px;">
        <a href="tambah.php" class="btn btn-sm btn-info">Tambah</a>
    </div> 
        <table class="table table-bordered table-hover">
            <thead>
                <tr class="bg-primary text-light">
                    <th>No</th>
                    <th>Merk</th>
                    <th>Serial Number</th>
                    <th>Kondisi</th>
                    <th>NUP</th>
                    <th>Foto</th>
                    <th>Serial Number PC</th>
                    <th>OPSI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../koneksi.php';
                $data = mysqli_query($koneksi,"select * from ups");
                $no = 1;
                if (mysqli_num_rows($data) > 0) {
                while($d=mysqli_fetch_array($data)){
                    ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?php echo $d['merk']; ?></td>
                        <td><?php echo $d['serial_number']; ?></td>
                        <td><?php echo $d['kondisi']; ?></td>
                        <td><?php echo $d['nup']; ?></td>
                        <td>
                            <a href="foto/<?= $d['foto']; ?>" target="_blank">
                                <img src="foto/<?= $d['foto']; ?>" style="width: 100px;">
                            </a>
                        </td>
                        <td><?php echo $d['serial_monitor']; ?></td>
                        <td>
                        <a href="info.php?serial_monitor=<?php echo $d['serial_monitor']; ?>" target="_blank" class="btn btn-sm btn-warning">Info</a>
                            <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                    $no++; 
                }
            }else { 
                ?>
                <tr>
                    <td colspan="7">Data belum ada</td>
                </tr>
                <?php 
            } 
            ?>
        </tbody>
    </table>
</div>

<?php include('../layout/footer.php');?>
