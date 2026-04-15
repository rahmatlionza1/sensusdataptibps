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
                <option value="SOSIAL">SOSIAL</option>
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
                <label>Keberadaan APK di</label>
                <select name="keb" required="" class="form-control">
                <option value="Mitra">Mitra</option>
                <option value="Organik">Organik</option>
                </select>
            </div>
            <div class="mt-2 col">
                <label>Kegiatan</label>
                <select name="kegiatan" required="" class="form-control">
                <option value="survei">Survei</option>
                <option value="sensus">Sensus</option>
                </select>
            </div>
            <div class="mt-2 col">
                <label>Nama Kegiatan</label>
                <input type="text" name="nk" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Dokumentasi Permasalahan</label>
                <input type="file" name="foto" required="" class="form-control"/>
            </div>
            <div class="mt-2 col">
                <label>Jelaskan Peramasalahan yang dialami</label>
                <input type="text" name="ket" required="" class="form-control">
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
            $keb = $_POST['keb'];
            $kegiatan = $_POST['kegiatan'];
            $nk = $_POST['nk'];
            $nama_foto1 = $_FILES['foto']['name'];
            $file_tmp1 = $_FILES['foto']['tmp_name'];
            $acak1 = rand(1,99999);
            if($nama_foto1 != "") {
                $nama_unik1 = $acak1.'_'.$nama_foto1;
                move_uploaded_file($file_tmp1, 'foto/'.$nama_unik1);
            } else {
                $nama_unik1 = NULL;
            }
            $foto = $nama_unik1;
            $ket = $_POST['ket'];
        
            
            $datas = mysqli_query($koneksi, "INSERT INTO fasih (keberadaan, np, tanggal_kejadian,keb, kegiatan, nk, foto, ket) 
            VALUES('$keberadaan', '$np', '$tanggal_kejadian','$keb', '$kegiatan', '$nk', '$foto', '$ket')") or die(mysqli_error($koneksi));

            echo "<script>alert('Data berhasil disimpan.'); window.location='../user_index.php';</script>";
        }
        ?>
    </div>
</div>
<?php
include('../layout/footer.php');
?>
