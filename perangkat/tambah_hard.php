<?php
include('../layout/header.php');
?>
<div class="card mt-3">
    <div class="card-header">
        Lengkapi Form Dibawah Ini
    </div>
    <div class="card-body">
        <form action="" method="post" role="form" enctype="multipart/form-data">
            <div class="mt-2 col">
                <label>Keberadaan Perangkat TI di Fungsi</label>
                <select name="keberadaan" required="" class="form-control">
                <option value="TATA USAHA">TATA USAHA</option>
                <option value="SOSIA">SOSIAL</option>
                <option value="DISTRIBUSI">DISTRIBUSI</option>
                <option value="NERWILIS">NERWILIS</option>
                <option value="IPDS">IPDS</option>
                <option value="PRODUKSI">PRODUKSI</option>
                <option value="KEPALA">KEPALA</option>
                <option value="MITRA">MITRA</option>
                </select>
            </div>
            <div class="mt-2 col">
                <label>Nama Pelapor</label>
                <input type="text" name="np" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Tanggal Kejadian</label>
                <input type="date" name="tanggal_kejadian" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Nama Hardware</label>
                <input type="text" name="nama" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Jenis Hardware</label>
                <select name="jenis" required="" class="form-control">
                <option value="PC">PC</option>
                <option value="LAPTOP">LAPTOP</option>
                <option value="UPS">UPS</option>
                <option value="PRINTER">PRINTER</option>
                <option value="SCANNER">SCANNER</option>
                </select>
            </div>
            <div class="mt-2 col">
                <label>Foto Spesifikasi</label>
                <input type="file" name="foto_spesifikasi" required="" class="form-control"/>
            </div>
            </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Kirim</button>
        </form>
        <?php
        include('../koneksi.php');
     
        if (isset($_POST['submit'])) {
            $keberadaan = $_POST['keberadaan'];
            $np = $_POST['np'];
            $tanggal_kejadian = $_POST['tanggal_kejadian'];
            $nama = $_POST['nama'];
            $jenis= $_POST['jenis'];
        
            $nama_foto1 = $_FILES['foto_spesifikasi']['name'];
            $file_tmp1 = $_FILES['foto_spesifikasi']['tmp_name'];
            $acak1 = rand(1,99999);
            if($nama_foto1 != "") {
                $nama_unik1 = $acak1.'_'.$nama_foto1;
                move_uploaded_file($file_tmp1, 'foto/'.$nama_unik1);
            } else {
                $nama_unik1 = NULL;
            }
            $foto_spesifikasi = $nama_unik1;
        
            
            $datas = mysqli_query($koneksi, "INSERT INTO hardware (keberadaan, np, tanggal_kejadian, nama, jenis, foto_spesifikasi) 
            VALUES('$keberadaan', '$np', '$tanggal_kejadian', '$nama', '$jenis', '$foto_spesifikasi')") or die(mysqli_error($koneksi));

            echo "<script>alert('Data berhasil disimpan.'); window.location='../admin/hardware.php';</script>";
        }
        ?>
    </div>
</div>
<?php
include('../layout/footer.php');
?>
