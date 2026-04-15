<?php include '../layout/header1.php'; ?>
<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Filter Laporan EMAIL</h4>
        </div>
        <div class="panel-body">

            <form action="penanganane.php" method="get">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Jenis Permohonan</th>
                        <th width="1%"></th>
                    </tr>
                    <tr>
                        <td>
                            <br/>
                            <label>Pilih Jenis Permohonan</label>
                            <select name="jenis" class="form-control">
                                <option value="Reset Password">Reset Password</option>
                                <option value="Penonaktifan Email">Penonaktifan Email</option>
                                <option value="Buat Email Baru">Buat Email Baru</option>
                            </select>                        
                        </td>
                        <td>
                            <br/>
                            <input type="submit" class="btn btn-primary" value="Filter">
                        </td>
                    </tr>
                </table>
            </form>

        </div>
    </div>
    <br/>

    <?php
    if(isset($_GET['jenis'])){
        $keberadaan = $_GET['jenis']; 
        
        ?>
        <div class="panel">
            <div class="panel-heading">
                <h4>Data Laporan Jenis Permohonan: <b><?php echo $keberadaan; ?></b></h4>
            </div>
            <div class="panel-body">
                <br/>
                <br/>
                <table class="table table-bordered table-striped">
                    <tr>
                        <th width="1%">No</th>
                        <th>Nama Pemohon</th>
                        <th>Tanggal Permohonan</th>
                        <th>Jenis Permohonan</th>
                        <th>Nama Penanggung Jawab</th>
                        <th>Tanggal Penanganan</th>
                        <th>Penanganan</th>
                    </tr>

                    <?php
                    include '../koneksi.php';
                    $data = mysqli_query($koneksi, "SELECT np, tanggal_permohonan, jenis, nama_pj, tgl_penanganan, penanganan FROM email WHERE jenis LIKE '%$keberadaan%' ORDER BY id DESC");
                    $no = 1;
                    while($d = mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $d['np']; ?></td>
                            <td><?php echo $d['tanggal_permohonan']; ?></td>
                            <td><?php echo $d['jenis']; ?></td>
                            <td><?php echo $d['nama_pj']; ?></td>
                            <td><?php echo $d['tgl_penanganan']; ?></td>
                            <td><?php echo $d['penanganan']; ?></td> 
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
    <?php } ?>
</div>
<?php include '../layout/footer.php'; ?>
