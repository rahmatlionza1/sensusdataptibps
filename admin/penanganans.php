<?php include '../layout/header1.php'; ?>
<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Filter Laporan Software</h4>
        </div>
        <div class="panel-body">

            <form action="penanganans.php" method="get">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Keberadaan Perangkat TI</th>
                        <th width="1%"></th>
                    </tr>
                    <tr>
                        <td>
                            <br/>
                            <label>Pilih Keberadaan Perangkat TI</label>
                            <select name="keberadaan" class="form-control">
                            <option value="TATA USAHA">TATA USAHA</option>
                            <option value="SOSIA">SOSIAL</option>
                            <option value="DISTRIBUSI">DISTRIBUSI</option>
                            <option value="NERWILIS">NERWILIS</option>
                            <option value="IPDS">IPDS</option>
                            <option value="PRODUKSI">PRODUKSI</option>
                            <option value="KEPALA">KEPALA</option>
                            <option value="MITRA">MITRA</option>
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
    if(isset($_GET['keberadaan'])){
        $keberadaan = $_GET['keberadaan']; 
        
        ?>
        <div class="panel">
            <div class="panel-heading">
                <h4>Data Laporan Perangkat TI Keberadaaan di: <b><?php echo $keberadaan; ?></b></h4>
            </div>
            <div class="panel-body">
                <br/>
                <br/>
                <table class="table table-bordered table-striped">
                    <tr>
                        <th width="1%">No</th>
                        <th>Keberadaan Perangkat TI di</th>
                        <th>Nama Pelapor</th>
                        <th>Tanggal Kejadian</th>
                        <th>Nama Software</th>
                        <th>Jenis Hardware yang akan diinstal</th>
                        <th>Nama Penanggung Jawab</th>
                        <th>Tanggal Penanganan</th>
                        <th>Catatan</th>
                    </tr>

                    <?php
                    include '../koneksi.php';
                    $data = mysqli_query($koneksi, "SELECT keberadaan, np, tanggal_kejadian, nama, jenis, nama_pj, tanggal_penanganan, penanganan FROM software WHERE keberadaan LIKE '%$keberadaan%' ORDER BY id DESC");
                    $no = 1;
                    while($d = mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $d['keberadaan']; ?></td>
                            <td><?php echo $d['np']; ?></td>
                            <td><?php echo $d['tanggal_kejadian']; ?></td>
                            <td><?php echo $d['nama']; ?></td>
                            <td><?php echo $d['jenis']; ?></td>
                            <td><?php echo $d['nama_pj']; ?></td>
                            <td><?php echo $d['tanggal_penanganan']; ?></td>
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
