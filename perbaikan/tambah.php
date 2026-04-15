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
                <label>Jenis Perangkat</label>
                <select id="jenis" name="jenis" required="" class="form-control" onchange="togglePerangkat()">
                    \<option value="Software">Software</option>
                    <option value="Hardware">Hardware</option>
                </select>
            </div>
            <!-- Form muncul jika memilih Hardware -->
            <div id="form_perangkat">
                <div class="mt-2 col">
                    <label>Perangkat TI yang bermasalah</label>
                    <select name="perangkat" class="form-control">
                        <option value="Laptop/Notebook">Laptop/Notebook</option>
                        <option value="PC">PC</option>
                        <option value="Monitor PC">Monitor PC</option>
                        <option value="Jaringan">Jaringan</option>
                        <option value="Printer">Printer</option>
                        <option value="UPS">UPS</option>
                    </select>
                </div>
            </div>

            <div class="mt-2 col">
                <label>Foto Perangkat TI</label>
                <input type="file" name="foto" required="" class="form-control"/>
            </div>
            
            <div class="mt-2 col">
                <label>Jelaskan permasalahan yang dialami</label>
                <input type="text" name="ket" required="" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary mt-3" name="submit" value="simpan">Kirim</button>
        </form>

        <script>
            function togglePerangkat() {
                var jenisMasalah = document.getElementById('jenis').value;
                var formPerangkat = document.getElementById('form_perangkat');
                if (jenisMasalah === 'Hardware') {
                    formPerangkat.style.display = 'block';
                } else {
                    formPerangkat.style.display = 'none';
                    document.querySelector('select[name="perangkat"]').value = ''; 
                }
            }
            window.onload = togglePerangkat;
        </script>

        <?php
        include('../koneksi.php');
     
        if (isset($_POST['submit'])) {
            $keberadaan = $_POST['keberadaan'];
            $np = $_POST['np'];
            $tanggal_kejadian = $_POST['tanggal_kejadian'];
            $jenis = $_POST['jenis'];
            $ket = $_POST['ket'];

            $perangkat = NULL;
            $foto = NULL;

            if ($jenis === 'Hardware') {
                $perangkat = $_POST['perangkat'];
            }

            $nama_foto1 = $_FILES['foto']['name'];
            $file_tmp1 = $_FILES['foto']['tmp_name'];
            $acak1 = rand(1,99999);
            if($nama_foto1 != "") {
                $nama_unik1 = $acak1.'_'.$nama_foto1;
                move_uploaded_file($file_tmp1, 'foto/'.$nama_unik1);
                $foto = $nama_unik1;
            }

            $datas = mysqli_query($koneksi, "INSERT INTO perbaikan (keberadaan, np, tanggal_kejadian, jenis, perangkat, foto, ket) 
            VALUES('$keberadaan', '$np', '$tanggal_kejadian', '$jenis', '$perangkat', '$foto', '$ket')") or die(mysqli_error($koneksi));

            echo "<script>alert('Data berhasil disimpan.'); window.location='../admin/perbaikan.php';</script>";
        }
        ?>
    </div>
</div>
<?php
include('../layout/footer.php');
?>

