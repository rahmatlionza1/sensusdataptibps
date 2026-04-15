<?php include '../layout/header1.php'; ?>
<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Filter Laporan ZOOM</h4>
        </div>
        <div class="panel-body">

            <form action="penangananz.php" method="get">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Dari Tanggal</th>
                        <th>Sampai Tanggal</th>
                        <th width="1%"></th>
                    </tr>
                    <tr>
                        <td>
                            <br/>
                            <input type="date" name="tgl_dari" class="form-control">
                        </td>
                        <td>
                            <br/>
                            <input type="date" name="tgl_sampai" class="form-control">
                            <br/>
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
    if(isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])){
        $dari = $_GET['tgl_dari'];
        $sampai = $_GET['tgl_sampai'];
        ?>
        <div class="panel">
            <div class="panel-heading">
                <h4>Data Laporan dari <b><?php echo $dari; ?></b> sampai <b><?php echo $sampai; ?></b></h4>
            </div>
            <div class="panel-body">
                <br/>
                <br/>
                <table class="table table-bordered table-striped">
                    <tr>
                        <th width="1%">No</th>
                        <th>Nama Pemohon</th>
                        <th>Tanggal Permohonan</th>
                        <th>Nama Kegiatan Zoom</th>
                        <th>Tanggal Pelaksanaan</th>
                        <th>Nama Penanggung Jawab</th>
                        <th>Penanganan</th>
                    </tr>

                    <?php
                    include '../koneksi.php';
                    $query = "SELECT np, tanggal_permohonan, kegiatan, tanggal_pelaksanaan, nama_pj, penanganan 
                              FROM zoom 
                              WHERE tanggal_pelaksanaan BETWEEN '$dari' AND '$sampai' 
                              ORDER BY id DESC";
                    $data = mysqli_query($koneksi, $query);
                    $no = 1;
                    while($d = mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $d['np']; ?></td>
                            <td><?php echo $d['tanggal_permohonan']; ?></td>
                            <td><?php echo $d['kegiatan']; ?></td>
                            <td><?php echo $d['tanggal_pelaksanaan']; ?></td>
                            <td><?php echo $d['nama_pj']; ?></td>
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
 