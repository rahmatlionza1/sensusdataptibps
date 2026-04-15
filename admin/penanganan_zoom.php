<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-body">
        <?php
        include '../koneksi.php'; 
        $id = $_GET['id']; 
        
        $data = mysqli_query($koneksi, "SELECT * FROM zoom WHERE id = '$id'");
        $row = mysqli_fetch_assoc($data);
        ?>
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
            
            <div class="mt-2 col">
                <label>Nama Pemohon</label>
                <input type="text" name="np" class="form-control" value="<?= $row['np']; ?>" readonly>
            </div>
            
            <div class="mt-2 col">
                <label>Nama Kegiatan Zoom</label>
                <input type="text" name="kegiatan" class="form-control" value="<?= $row['kegiatan']; ?>" readonly>
            </div>

            <div class="mt-2 col">
                <label>Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal_pelaksanaan" class="form-control" value="<?= $row['tanggal_pelaksanaan']; ?>" readonly>
            </div>

            <div class="mt-2 col">
                <label>Nama Petugas Penanganan</label>
                <input type="text" name="nama_pj" required="" class="form-control">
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
            $penanganan = $_POST['penanganan'];

    
            $update = mysqli_query($koneksi, "UPDATE zoom SET nama_pj='$nama_pj', penanganan='$penanganan' WHERE id='$id'");
            
            if ($update) {
                echo "<script>alert('Data berhasil disimpan.'); window.location='zoom.php';</script>";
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
