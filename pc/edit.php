<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-header">
        Edit Data PC
    </div>
    <div class="card-body">
        <?php
        include '../koneksi.php'; 
        $id = $_GET['id']; 
        
        $data = mysqli_query($koneksi, "SELECT * FROM pc WHERE id = '$id'");
        $row = mysqli_fetch_assoc($data);
        ?>
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <input type="hidden" name="id" required="" value="<?= $row['id']; ?>">
            
            <div class="mt-2 col">
                <label>Nama Penanggung Jawab</label>
                <input type="text" name="nama_pj" required="" class="form-control" value="<?= $row['nama_pj']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>Jabatan</label>
                <input type="text" name="jabatan" required="" class="form-control" value="<?= $row['jabatan']; ?>">
            </div>

            <div class="mt-2 col">
                <label>Merk CPU</label>
                <input type="text" name="merk_cpu" required="" class="form-control" value="<?= $row['merk_cpu']; ?>">
            </div>

            <div class="mt-2 col">
                <label>Serial Number</label>
                <input type="text" name="sn_cpu" required="" class="form-control" value="<?= $row['sn_cpu']; ?>">
            </div>
            <div class="mt-2 col">
                <label>Merk Monitor</label>
                <input type="text" name="merk_monitor" required="" class="form-control" value="<?= $row['merk_monitor']; ?>">
            </div>

            <div class="mt-2 col">
                <label>Serial Number</label>
                <input type="text" name="sn_monitor" required="" class="form-control" value="<?= $row['sn_monitor']; ?>">
            </div>

            <div class="mt-2 col">
                <label>OS</label>
                <select name="os" required="" class="form-control">
                <option value="Windows 7 Ultimate" <?= $row['os'] == 'windows7' ? 'selected' : ''; ?>>Windows 7 Ultimate</option>
                <option value="Windows 7 Professional" <?= $row['os'] == 'windows7' ? 'selected' : ''; ?>>Windows 7 Professional</option>
                <option value="windows8" <?= $row['os'] == 'windows8' ? 'selected' : ''; ?>>Windows8</option>
                <option value="Windows 10 Pro" <?= $row['os'] == 'windows10' ? 'selected' : ''; ?>>Windows 10 Pro</option>
                <option value="Windows 11 Pro" <?= $row['os'] == 'windows11' ? 'selected' : ''; ?>>Windows 11 Pro</option>
                <option value="Windows 11 Home Single Language" <?= $row['os'] == 'windows11' ? 'selected' : ''; ?>>Windows 11 Home Single Language</option>
                </select>
            </div>

            <div class="mt-2 col">
                <label>Version</label>
                <input type="text" name="versi" required="" class="form-control" value="<?= $row['versi']; ?>">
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
                <label>Akun Microsoft</label>
                <input type="text" name="akun" required="" class="form-control" value="<?= $row['akun']; ?>">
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
                <img src="foto/<?= $row['foto_spesifikasi']; ?>" class="col-3">
                <input type="hidden" name="foto_sebelumnya1" value="<?= $row['foto_spesifikasi']; ?>">
            </div>
            
            <div class="mt-2 col">
                <label>Foto Baru (abaikan jika tidak ingin ganti foto)</label>
                <input type="file" name="foto_spesifikasi" class="form-control">
            </div>

            
            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Update Data</button>
        </form>
        
        <?php
        if (isset($_POST['submit'])) {
            $nama_pj = $_POST['nama_pj'];
            $jabatan = $_POST['jabatan'];
            $merk_cpu = $_POST['merk_cpu'];
            $sn_cpu = $_POST['sn_cpu'];
            $merk_monitor = $_POST['merk_monitor'];
            $sn_monitor = $_POST['sn_monitor'];
            $os = $_POST['os'];
            $versi = $_POST['versi'];
            $sm = $_POST['sm'];
            $st = $_POST['st'];
            $ram = $_POST['ram'];
            $processor = $_POST['processor'];
            $host_name = $_POST['host_name'];
            $akun = $_POST['akun'];
            $ket = $_POST['ket'];
            $kondisi = $_POST['kondisi'];
            $nup = $_POST['nup'];

            if($_FILES['foto_spesifikasi']['name'] != "") {
                $nama_foto1 = $_FILES['foto_spesifikasi']['name'];
                $file_tmp1 = $_FILES['foto_spesifikasi']['tmp_name'];
                $acak1 = rand(1,99999);
                $nama_unik1 = $acak1.'_'.$nama_foto1;
                move_uploaded_file($file_tmp1, '../pc/foto/'.$nama_unik1);
            } else {
                $nama_unik1 = $_POST['foto_sebelumnya1'];
            }
            $foto_spesifikasi = $nama_unik1;

            mysqli_query($koneksi, "UPDATE pc SET nama_pj='$nama_pj', jabatan='$jabatan', merk_cpu='$merk_cpu', sn_cpu='$sn_cpu', merk_monitor='$merk_monitor', sn_monitor='$sn_monitor', os='$os', versi='$versi', sm='$sm', st='$st', ram='$ram',  processor='$processor', host_name='$host_name', akun='$akun', ket='$ket', kondisi='$kondisi', nup='$nup', foto_spesifikasi='$foto_spesifikasi'  WHERE id='$id'") or die(mysqli_error($koneksi));
            echo "<script>alert('Data berhasil diupdate.'); window.location='index.php';</script>";
        }
        ?>
    </div>
</div>

<?php
include('../layout/footer.php');
?>
