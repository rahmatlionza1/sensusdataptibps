<?php
include('../layout/header1.php');
include '../koneksi.php';

$baik = mysqli_query($koneksi, "SELECT * FROM pc WHERE kondisi = 'Baik'");
$jumlah_baik = mysqli_num_rows($baik);

$rusak_ringan = mysqli_query($koneksi, "SELECT * FROM pc WHERE kondisi = 'Rusak Ringan'");
$jumlah_rusak_ringan = mysqli_num_rows($rusak_ringan);

$rusak_berat = mysqli_query($koneksi, "SELECT * FROM pc WHERE kondisi = 'Rusak Berat'");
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
    .dashboard-container, .card, .dashboard, .table-container, .aboutbg {
        text-align: center;
        background: rgba(255, 255, 255, 0.9);
        padding: 20px;
        margin: 20px auto;
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow-x: auto;
    }

    .btn-container {
        text-align: right;
        margin-bottom: 20px;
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
    <h1>DAFTAR INFORMASI PERANGKAT PC</h1>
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
    <div style="text-align: left; margin: 20px;">
        <a href="tambah.php" class="btn btn-sm btn-info">Tambah</a>
    </div>    
    <table class="table table-bordered table-hover">
        <thead>
            <tr class="bg-primary text-light">
                <th>No</th>
                <th>Nama Penanggung Jawab</th>
                <th>Jabatan</th>
                <th>Merk CPU</th>
                <th>Serial Number</th>
                <th>Merk Monitor</th>
                <th>Serial Number</th>
                <th>OS</th>
                <th>Version</th>
                <th>System Model</th>
                <th>System Type</th>
                <th>RAM</th>
                <th>Processor</th>
                <th>Host Name</th>
                <th>Akun Microsoft</th>
                <th>Keterangan</th>
                <th>Kondisi</th>
                <th>NUP</th>
                <th>Foto Spesifikasi</th>
                <th>OPSI</th>
            </tr>
        </thead>
        <tbody>
        <?php
        include '../koneksi.php'; 
        $datas = mysqli_query($koneksi, "SELECT * FROM pc") or die(mysqli_error($koneksi));
        $no = 1; 
        if (mysqli_num_rows($datas) > 0) {
            while ($row = mysqli_fetch_assoc($datas)) {
        ?>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= $row['nama_pj']; ?></td>
                    <td><?= $row['jabatan']; ?></td>
                    <td><?= $row['merk_cpu']; ?></td>
                    <td><?= $row['sn_cpu']; ?></td>
                    <td><?= $row['merk_monitor']; ?></td>
                    <td><?= $row['sn_monitor']; ?></td>
                    <td><?= $row['os']; ?></td>
                    <td><?= $row['versi']; ?></td>
                    <td><?= $row['sm']; ?></td>
                    <td><?= $row['st']; ?></td>
                    <td><?= $row['ram']; ?>GB</td>
                    <td><?= $row['processor']; ?></td>
                    <td><?= $row['host_name']; ?></td>
                    <td><?= $row['akun']; ?></td>
                    <td><?= $row['ket']; ?></td>
                    <td><?= $row['kondisi']; ?></td>
                    <td><?= $row['nup']; ?></td>
                    <td>
                        <?php if (isset($row['foto_spesifikasi']) && !empty($row['foto_spesifikasi'])) { ?>
                            <a href="foto/<?= $row['foto_spesifikasi']; ?>" target="_blank">
                                <img src="foto/<?= $row['foto_spesifikasi']; ?>" style="width: 100px;">
                            </a>
                        <?php } else { ?>
                            <span>No Photo</span>
                        <?php } ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info">Edit</a> 
                        <a href="detail.php?id=<?= $row['id']; ?>" target="_blank" class="btn btn-sm btn-warning">Detail</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin hapus data ini?');">Hapus</a>
                    </td>
                </tr>
        <?php 
                $no++; 
            }
        } else { 
        ?>
            <tr>
                <td colspan="7">Data belum ada</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php
include('../layout/footer.php');
?>
