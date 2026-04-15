<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-header">
        Tambah Data Baru
    </div>
    <div class="card-body">
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <div class="mt-2 col">
                <label>Merk</label>
                <input type="text" name="merk" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Serial Number</label>
                <input type="text" name="serial_number" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Kondisi</label>
                <select name="kondisi" required="" class="form-control">
                <option value="Baik">Baik</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
                </select>
            </div>
            <div class="mt-2 col">
                <label>NUP</label>
                <input type="text" name="nup" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Foto</label>
                <input type="file" name="foto" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Serial Number PC</label>
                <input type="text" name="serial_monitor" required="" class="form-control">
            </div>
            </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Simpan</button>
        </form>
        <?php
        include('../koneksi.php');
        
        if (isset($_POST['submit'])) {
            $merk = $_POST['merk'];
            $serial_number = $_POST['serial_number'];
            $kondisi= $_POST['kondisi'];
            $nup= $_POST['nup'];

            $nama_foto1 = $_FILES['foto']['name'];
            $file_tmp1 = $_FILES['foto']['tmp_name'];
            $acak1 = rand(1,99999);
            if($nama_foto1 != "") {
                $nama_unik1 = $acak1.'_'.$nama_foto1;
                move_uploaded_file($file_tmp1, '../ups/foto/'.$nama_unik1);
            } else {
                $nama_unik1 = NULL;
            }
            $foto = $nama_unik1;

            $serial_monitor = $_POST['serial_monitor'];
     
    
            $data = mysqli_query($koneksi, "INSERT INTO ups (merk, serial_number, kondisi, nup, foto, serial_monitor) 
            VALUES('$merk', '$serial_number', '$kondisi', '$nup', '$foto', '$serial_monitor')") or die(mysqli_error($koneksi));

            echo "<script>alert('Data berhasil disimpan.'); window.location='index.php';</script>";
        }
        ?>
    </div>
</div>
<?php
include('../layout/footer.php');
?>
