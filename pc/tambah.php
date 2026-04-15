<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-header">
        Tambah Data PC
    </div>
    <div class="card-body">
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <div class="mt-2 col">
                <label>Nama Penanggung Jawab</label>
                <input type="text" name="nama_pj" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Jabatan</label>
                <input type="text" name="jabatan" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Merk CPU</label>
                <input type="text" name="merk_cpu" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Serial Number</label>
                <input type="text" name="sn_cpu" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Merk Monitor</label>
                <input type="text" name="merk_monitor" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Serial Number</label>
                <input type="text" name="sn_monitor" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>OS</label>
                <select name="os" required="" class="form-control">
                <option value="Windows 7 Ultimate">Windows 7 Ultimate</option>
                <option value="Windows 7 Professional">Windows 7 Professional</option>
                <option value="Windows8">Windows8</option>
                <option value="Windows 10 Pro">Windows 10 Pro</option>
                <option value="Windows 11 Pro">Windows 11 Pro</option>
                <option value="Windows 11 Home Single Language">Windows 11 Home Single Language</option>
                </select> 
            </div>
            <div class="mt-2 col">
                <label>Version</label>
                <input type="text" name="versi" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>System Model</label>
                <input type="text" name="sm" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>System Type</label>
                <input type="text" name="st" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>RAM</label>
                <select name="ram" required="" class="form-control">
                <option value="2">2GB</option>
                <option value="4">4GB</option>
                <option value="6">6GB</option>
                <option value="8">8GB</option>
                <option value="16">16GB</option>
                <option value=">=16">>=16 GB</option>
                </select>
            </div>
            <div class="mt-2 col">
                <label>Processor</label>
                <input type="text" name="processor" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Host Name</label>
                <input type="text" name="host_name" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Akun Microsoft</label>
                <input type="text" name="akun" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Keterangan</label>
                <input type="text" name="ket" required="" class="form-control">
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
                <label>Foto Spesifikasi</label>
                <input type="file" name="foto_spesifikasi" required="" class="form-control"/>
            </div>
            </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Simpan</button>
        </form>
        <?php
        include('../koneksi.php');
        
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
 
              $nama_foto1 = $_FILES['foto_spesifikasi']['name'];
              $file_tmp1 = $_FILES['foto_spesifikasi']['tmp_name'];
              $acak1 = rand(1,99999);
              if($nama_foto1 != "") {
                  $nama_unik1 = $acak1.'_'.$nama_foto1;
                  move_uploaded_file($file_tmp1, '../pc/foto/'.$nama_unik1);
              } else {
                  $nama_unik1 = NULL;
              }
              $foto_spesifikasi = $nama_unik1;
            
    
            $datas = mysqli_query($koneksi, "INSERT INTO pc (nama_pj, jabatan, merk_cpu, sn_cpu, merk_monitor, sn_monitor, os, versi, sm, st, ram, processor, host_name, akun, ket, kondisi, nup, foto_spesifikasi) 
            VALUES('$nama_pj', '$jabatan', '$merk_cpu', '$sn_cpu', '$merk_monitor','$sn_monitor', '$os', '$versi', '$sm', '$st', '$ram', '$processor', '$host_name', '$akun', '$ket', '$kondisi', '$nup', '$foto_spesifikasi')") or die(mysqli_error($koneksi));

            echo "<script>alert('Data berhasil disimpan.'); window.location='index.php';</script>";
        }
        ?>
    </div>
</div>
<?php
include('../layout/footer.php');
?>
