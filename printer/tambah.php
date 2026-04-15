<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-header">
        Tambah Data PRINTER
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
                <label>Merk</label>
                <select name="merk" required="" class="form-control">
                <option value="Epson">Epson</option>
                <option value="HP">HP</option>
                </select>
            </div>
            <div class="mt-2 col">
                <label>Serial Number</label>
                <input type="text" name="serial_number" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Type</label>
                <input type="text" name="tipe" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>keterangan</label>
                <input type="text" name="keterangan" required="" class="form-control"/>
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
                <input type="text" name="nup" required="" class="form-control"/>
            </div>
            <div class="mt-2 col">
                <label>Foto</label>
                <input type="file" name="foto" required="" class="form-control"/>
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
            $merk = $_POST['merk'];
            $serial_number = $_POST['serial_number'];
            $tipe = $_POST['tipe'];
            $keterangan = $_POST['keterangan'];
            $kondisi = $_POST['kondisi'];
            $nup = $_POST['nup'];

            $nama_foto1 = $_FILES['foto']['name'];
              $file_tmp1 = $_FILES['foto']['tmp_name'];
              $acak1 = rand(1,99999);
              if($nama_foto1 != "") {
                  $nama_unik1 = $acak1.'_'.$nama_foto1;
                  move_uploaded_file($file_tmp1, '../printer/foto/'.$nama_unik1);
              } else {
                  $nama_unik1 = NULL;
              }
              $foto = $nama_unik1;
        
            
            $datas = mysqli_query($koneksi, "INSERT INTO printer (nama_pj, jabatan, merk, serial_number, tipe, keterangan, kondisi, nup, foto) 
            VALUES('$nama_pj', '$jabatan', '$merk', '$serial_number', '$tipe','$keterangan', '$kondisi', '$nup', '$foto')") or die(mysqli_error($koneksi));

            echo "<script>alert('Data berhasil disimpan.'); window.location='index.php';</script>";
        }
        ?>
    </div>
</div>
<?php
include('../layout/footer.php');
?>
