<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-body">
        <?php
        include '../koneksi.php'; 
        $id = $_GET['id']; 
        
        $data = mysqli_query($koneksi, "SELECT * FROM email WHERE id = '$id'");
        $row = mysqli_fetch_assoc($data);
        ?>
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
            
            <div class="mt-2 col">
                <label>Nama Pemohon</label>
                <input type="text" name="np" class="form-control" value="<?= $row['np']; ?>" readonly>
            </div>
            
            <div class="mt-2 col">
                <label>Jenis Permasalahan</label>
                <input type="text" name="jenis" class="form-control" value="<?= $row['jenis']; ?>" readonly>
            </div>

            <div class="mt-2 col">
                <label>Nama Petugas Penanganan</label>
                <input type="text" name="nama_pj" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Tanggal Penanganan</label>
                <input type="date" name="tgl_penanganan" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Penanganan</label>
                <input type="text" name="penanganan" required="" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Simpan Data</button>
        </form>
        
        <?php
        if (isset($_POST['submit'])) {
            $nama_pj = $_POST['nama_pj'];
            $tgl_penanganan = $_POST['tgl_penanganan'];
            $penanganan = $_POST['penanganan'];

    
            $update = mysqli_query($koneksi, "UPDATE email SET nama_pj='$nama_pj', tgl_penanganan='$tgl_penanganan', penanganan='$penanganan' WHERE id='$id'");
            
            if ($update) {
                echo "<script>alert('Data berhasil disimpan.'); window.location='email.php';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan data.'); window.location='index.php';</script>";
            }
        }
        ?>
    </div>
</div>

<?php
include('../layout/footer.php');
?>
