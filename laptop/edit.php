<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-header">
        Edit Data LAPTOP
    </div>
    <div class="card-body">
        <?php
        include '../koneksi.php'; 
        $id = $_GET['id']; 
        
        $data = mysqli_query($koneksi, "SELECT * FROM laptop WHERE id = '$id'");
        $row = mysqli_fetch_assoc($data);
        ?>
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <input type="hidden" name="id" required="" value="<?= $row['id']; ?>">
            
            <div class="mt-2 col">
                <label>Nama Penangung Jawab</label>
                <input type="text" name="nama_pj" required="" class="form-control" value="<?= $row['nama_pj']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>Jabatan</label>
                <input type="text" name="jabatan" required="" class="form-control" value="<?= $row['jabatan']; ?>">
            </div>

            <div class="mt-2 col">
                <label>Merk</label>
                <input type="text" name="merk" required="" class="form-control" value="<?= $row['merk']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>OS</label>
                <select name="os" required="" class="form-control">
                <option value="Windows 7 Ultimate" <?= $row['os'] == 'windows7' ? 'selected' : ''; ?>>Windows 7 Ultimate</option>
                <option value="Windows 7 Professional" <?= $row['os'] == 'windows7' ? 'selected' : ''; ?>>Windows 7 Professional</option>
                <option value="windows8" <?= $row['os'] == 'windows8' ? 'selected' : ''; ?>>Windows8</option>
                <option value="Windows 10 Pro" <?= $row['os'] == 'windows10' ? 'selected' : ''; ?>>Windows 10 Pro</option>
                <option value="Windows 10 IoT Enterprise LTSC" <?= $row['os'] == 'windows10' ? 'selected' : ''; ?>>Windows 10 IoT Enterprise LTSC</option>
                <option value="Windows 11 Pro" <?= $row['os'] == 'windows11' ? 'selected' : ''; ?>>Windows 11 Pro</option>
                <option value="Windows 11 Home Single Language" <?= $row['os'] == 'windows11' ? 'selected' : ''; ?>>Windows 11 Home Single Language</option>
                </select>
            </div>

            <div class="mt-2 col">
                <label>Version</label>
                <input type="text" name="version" required="" class="form-control" value="<?= $row['version']; ?>">
            </div>

            <div class="mt-2 col">
                <label>System Model</label>
                <input type="text" name="sm" required="" class="form-control" value="<?= $row['sm']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>System Type</label>
                <input type="text" name="st" required="" class="form-control" value="<?= $row['st']; ?>">
            </div>

            <div class="mt-2 col">
                <label>Serial Number</label>
                <input type="text" name="serial_number" required="" class="form-control" value="<?= $row['serial_number']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>RAM</label>
                <select name="ram" required="" class="form-control">
                <option value="2" <?= $row['ram'] == '2' ? 'selected' : ''; ?>>2GB</option>
                <option value="4" <?= $row['ram'] == '4' ? 'selected' : ''; ?>>4GB</option>
                <option value="6" <?= $row['ram'] == '6' ? 'selected' : ''; ?>>6GB</option>
                <option value="8" <?= $row['ram'] == '8' ? 'selected' : ''; ?>>8GB</option>
                <option value="16" <?= $row['ram'] == '16' ? 'selected' : ''; ?>>16GB</option>
                <option value=">=16" <?= $row['ram'] == '>=16' ? 'selected' : ''; ?>>>=16GB</option>
                </select>
            </div>

            <div class="mt-2 col">
                <label>Processor</label>
                <input type="text" name="processor" required="" class="form-control" value="<?= $row['processor']; ?>">
            </div>

            <div class="mt-2 col">
                <label>Host Name</label>
                <input type="text" name="host_name" required="" class="form-control" value="<?= $row['host_name']; ?>">
            </div>

            <div class="mt-2 col">
                <label>Keterangan</label>
                <input type="text" name="ket" required="" class="form-control" value="<?= $row['ket']; ?>">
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

            
            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Update Data</button>
        </form>
        
        <?php
        if (isset($_POST['submit'])) {
            $nama_pj = $_POST['nama_pj'];
            $jabatan = $_POST['jabatan'];
            $merk = $_POST['merk'];
            $os = $_POST['os'];
            $version = $_POST['version'];
            $sm = $_POST['sm'];
            $st = $_POST['st'];
            $serial_number = $_POST['serial_number'];
            $ram = $_POST['ram'];
            $processor = $_POST['processor'];
            $host_name = $_POST['host_name'];
            $ket = $_POST['ket'];
            $kondisi = $_POST['kondisi'];
            $nup = $_POST['nup'];
            $foto = $_POST['foto'];

            if($_FILES['foto']['name'] != "") {
                $nama_foto1 = $_FILES['foto']['name'];
                $file_tmp1 = $_FILES['foto']['tmp_name'];
                $acak1 = rand(1,99999);
                $nama_unik1 = $acak1.'_'.$nama_foto1;
                move_uploaded_file($file_tmp1, '../laptop/foto/'.$nama_unik1);
            } else {
                $nama_unik1 = $_POST['foto_sebelumnya1'];
            }
            $foto = $nama_unik1;
            
            mysqli_query($koneksi, "UPDATE laptop SET nama_pj='$nama_pj', jabatan='$jabatan', merk='$merk', os='$os', version='$version', sm='$sm', st='$st', serial_number='$serial_number', ram='$ram', processor='$processor', host_name='$host_name', ket='$ket', kondisi='$kondisi', nup='$nup', foto='$foto' WHERE id='$id'") or die(mysqli_error($koneksi));
            echo "<script>alert('Data berhasil diupdate.'); window.location='index.php';</script>";
        }
        ?>
    </div>
</div>

<?php
include('../layout/footer.php');
?>
