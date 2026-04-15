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
                <label>Nama Pemohon</label>
                <input type="text" name="np" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Tanggal Permohonan</label>
                <input type="date" name="tanggal_permohonan" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Nama Kegiatan Zoom</label>
                <input type="text" name="kegiatan" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal_pelaksanaan" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Detail Penjelasan</label>
                <input type="text" name="detail" required="" class="form-control">
            </div>
            <div class="mt-2 col">
                <label>Klik</label>
                <a href="https://drive.google.com/drive/folders/1gSIEzKToPpOLFBTZGwfffdDpX59CmKGl" target="_blank">Link Surat</a>
            </div>
            <div class="mt-2 col">
                <label>Upload Surat</label>
                <input type="file" name="foto" required="" class="form-control"/>
            </div>
            </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Kirim</button>
        </form>
        <?php
        include('../koneksi.php');
     
        if (isset($_POST['submit'])) {
            $np = $_POST['np'];
            $tanggal_permohonan = $_POST['tanggal_permohonan'];
            $kegiatan = $_POST['kegiatan'];
            $tanggal_pelaksanaan = $_POST['tanggal_pelaksanaan'];
            $detail = $_POST['detail'];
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
            
            $datas = mysqli_query($koneksi, "INSERT INTO zoom ( np, tanggal_permohonan, kegiatan, tanggal_pelaksanaan, detail, foto) 
            VALUES('$np', '$tanggal_permohonan','$kegiatan', '$tanggal_pelaksanaan', '$detail', '$foto')") or die(mysqli_error($koneksi));

            echo "<script>alert('Data berhasil disimpan.'); window.location='../user_index.php';</script>";
        }
        ?>
    </div>
</div>
<?php
include('../layout/footer.php');
?>
