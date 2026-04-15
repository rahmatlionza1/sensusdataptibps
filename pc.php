<?php
include('layout/header3.php');
include 'koneksi.php';

$baik = mysqli_query($koneksi, "SELECT * FROM pc WHERE kondisi = 'Baik'");
if ($baik) {
    $jumlah_baik = mysqli_num_rows($baik);
} else {
    echo "Error fetching condition Baik: " . mysqli_error($koneksi);
}

$rusak_ringan = mysqli_query($koneksi, "SELECT * FROM pc WHERE kondisi = 'Rusak Ringan'");
if ($rusak_ringan) {
    $jumlah_rusak_ringan = mysqli_num_rows($rusak_ringan);
} else {
    echo "Error fetching condition Rusak Ringan: " . mysqli_error($koneksi);
}

$rusak_berat = mysqli_query($koneksi, "SELECT * FROM pc WHERE kondisi = 'Rusak Berat'");
if ($rusak_berat) {
    $jumlah_rusak_berat = mysqli_num_rows($rusak_berat);
} else {
    echo "Error fetching condition Rusak Berat: " . mysqli_error($koneksi);
}
?>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

    body {
        font-family: 'Roboto', sans-serif;
        background-image: url('image/back.jpg');
        background-size: cover;
        background-repeat: no-repeat;
        color: #333
        margin: 0;
        padding: 0;
        line-height: 1.5;
    }

    .dashboard-container {
        text-align: center; 
        margin: 20px 0; 
    }

    .card-header {
        font-weight: bold;
        font-size: 30px;
        margin: 5px auto; 
        padding: 15px 20px; 
        border-radius: 5px;
        background-color: rgba(255, 255, 255, 0.9); 
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); 
        display: inline-block; 
    }


    .card-header:hover {
        background-color: rgba(255, 255, 255, 1);
    }

    .dashboard {
        display: flex;
        justify-content: space-around;
        margin: 20px auto;
        flex-wrap: wrap;
        max-width: 1200px; 
    }

    .card {
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        width: 250px;
        height: 150px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.2s, box-shadow 0.2s;
        margin: 10px; 
    }

    .card:hover {
        transform: scale(1.05);
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2); 
    }

    .bg-success {
        background-color: #d4edda; 
        color: #155724; 
    }

    .bg-warning {
        background-color: #fff3cd;
        color: #856404; 
    }

    .bg-danger {
        background-color: #f8d7da; 
        color: #721c24; 
    }

    h5 {
        margin-bottom: 10px;
        font-size: 20px; 
        font-weight: 600;
    }

    p {
        font-size: 28px; 
        font-weight: bold;
        margin: 0;
    }

    a {
        text-decoration: none; 
        color: inherit; 
    }

    a:hover {
        text-decoration: none; 
    }

    .aboutbg {
    background: rgba(255, 255, 255, 0.9);
    padding: 20px;
    margin: 20px auto; /* Margin untuk spasi vertikal */
    width: 150%; /* Pastikan mencakup lebar penuh */
    max-width: 1500px; /* Sesuaikan jika diperlukan */
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow-x: auto; /* Tambahkan overflow untuk table yang lebar */
}

table {
    width: 150%; /* Pastikan tabel juga mengambil lebar penuh */
    border-collapse: collapse; /* Opsional: untuk menghapus spasi antara border tabel */
}

</style>

<div class="home" id="home">
    <h1>DAFTAR INFORMASI PERANGKAT PC</h1>
</div>

<div class="dashboard">
        <div class="card bg-success">
            <h5>KONDISI PERANGKAT BAIK</h5>
            <p><?php echo $jumlah_baik; ?></p>
        </div>

        <div class="card bg-warning">
            <h5>KONDISI PERANGKAT RUSAK RINGAN</h5>
            <p><?php echo $jumlah_rusak_ringan; ?></p>
        </div>

        <div class="card bg-danger">
            <h5>KONDISI PERANGKAT RUSAK BERAT</h5>
            <p><?php echo $jumlah_rusak_berat; ?></p>
        </div>
    </div>

    <div class="aboutbg">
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
            </tr>
        </thead>
        <tbody>
        <?php
        include 'koneksi.php'; 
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
                        <a href="pc/foto/<?= $row['foto_spesifikasi']; ?>" target="_blank">
                            <img src="pc/foto/<?= $row['foto_spesifikasi']; ?>" style="width: 100px;">
                        </a>
                    </td>
                </tr>
        <?php 
                $no++; 
            }
        } else { 
        ?>
            <tr>
                <td colspan="18">Data belum ada</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</div>
<?php
include('layout/footer.php');
?>
