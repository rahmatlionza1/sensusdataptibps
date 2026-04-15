<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-header">
        EDIT DATA UPS
    </div>
    <div class="card-body">
        <?php
        include '../koneksi.php'; 
        $id = $_GET['id']; 
        
        $data = mysqli_query($koneksi, "SELECT * FROM ups WHERE id = '$id'");
        $row = mysqli_fetch_assoc($data);
        ?>
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <input type="hidden" name="id" required="" value="<?= $row['id']; ?>">
            
            <div class="mt-2 col">
                <label>Merk</label>
                <input type="text" name="merk" required="" class="form-control" value="<?= $row['merk']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>Serial Number</label>
                <input type="text" name="serial_number" required="" class="form-control" value="<?= $row['serial_number']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>Kondisi</label>
                <select name="kondisi" required="" class="form-control">
                <option value="Baik" <?= $row['kondisi'] == '0' ? 'selected' : ''; ?>>Baik</option>
                <option value="Rusak Ringan" <?= $row['kondisi'] == '1' ? 'selected' : ''; ?>>Rusak Ringan</option>
                <option value="Rusak Berat" <?= $row['kondisi'] == '2' ? 'selected' : ''; ?>>Rusak Berat</option>
                </select>
            </div>

            <div class="mt-2 col">
                <label>NUP</label>
                <input type="text" name="nup" required="" class="form-control" value="<?= $row['nup']; ?>">
            </div>

            <div class="mt-2 col">
                <label>Foto Sebelumnya</label>
                <br>
                <img src="foto/<?= $row['foto']; ?>" class="col-3">
                <input type="hidden" name="foto_sebelumnya1" value="<?= $row['foto']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>Foto Baru (abaikan jika tidak ingin ganti foto)</label>
                <input type="file" name="foto" class="form-control">
            </div>

            <div class="mt-2 col">
                <label>Serial Number PC</label>
                <input type="text" name="serial_monitor" required="" class="form-control" value="<?= $row['serial_monitor']; ?>">
            </div>


            
            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Update Data</button>
        </form>
        
        <?php
        if (isset($_POST['submit'])) {
            $merk = $_POST['merk'];
            $serial_number = $_POST['serial_number'];
            $kondisi = $_POST['kondisi'];
            $nup = $_POST['nup'];

            if($_FILES['foto']['name'] != "") {
                $nama_foto1 = $_FILES['foto']['name'];
                $file_tmp1 = $_FILES['foto']['tmp_name'];
                $acak1 = rand(1,99999);
                $nama_unik1 = $acak1.'_'.$nama_foto1;
                move_uploaded_file($file_tmp1, '../ups/foto/'.$nama_unik1);
            } else {
                $nama_unik1 = $_POST['foto_sebelumnya1'];
            }
            $foto = $nama_unik1;
            $serial_monitor = $_POST['serial_monitor'];
            
            
            mysqli_query($koneksi, "UPDATE ups SET merk='$merk', serial_number='$serial_number', kondisi='$kondisi', nup='$nup', foto='$foto', serial_monitor='$serial_monitor' WHERE id='$id'") or die(mysqli_error($koneksi));
            echo "<script>alert('Data berhasil diupdate.'); window.location='index.php';</script>";
        }
        ?>
    </div>
</div>

<?php
include('../layout/footer.php');
?>
