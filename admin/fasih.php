<?php include
('../layout/header1.php'); 
?>

<style>
        .aboutbg {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            margin: 20px auto;
            width: 200%; 
            max-width: 1500px; 
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        .table-container {
            text-align: center;
        }

        .btn-container {
            text-align: right;
            margin-bottom: 20px;
        }
</style>


<div class="card mt-3">
    <div class="card-header" style="font-weight: bold; font-size: 20px;">
        Daftar Layanan Aplikasi FASIH 
    </div>
    <div class="btn-container">
    <a href="../aplikasi/tambah_fasih.php" class="btn btn-sm btn-info pull-right" style="margin: 25px;" >Tambah</a>
    </div>
    <div class="aboutbg table-container">
        <table class="table table-bordered table-hover" id="dataTable">
            <thead>
                <tr class="bg-primary text-light">
                    <th>No</th>
                    <th>Keberadaan Perangkat TI di Fungsi</th>
                    <th>Nama Pelapor</th>
                    <th>Tanggal Kejadian</th>
                    <th>Keberadaan APK di</th>
                    <th>Kegiatan</th>
                    <th>Nama Kegiatan</th>
                    <th>Dokumentasi Permasalahan</th>
                    <th>Permasalahan yang dialami</th>
                    <th>OPSI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../koneksi.php';
                $datas = mysqli_query($koneksi, "SELECT * FROM fasih ORDER BY id DESC") or die(mysqli_error($koneksi));
                $no = 1;
                
                if (mysqli_num_rows($datas) > 0) {
                    while ($row = mysqli_fetch_assoc($datas)) {
                ?>
                        <tr id="row-<?= $row['id']; ?>">
                            <td><?= $no; ?></td>
                            <td><?= htmlspecialchars($row['keberadaan']); ?></td>
                            <td><?= htmlspecialchars($row['np']); ?></td>
                            <td><?= htmlspecialchars($row['tanggal_kejadian']); ?></td>
                            <td><?= htmlspecialchars($row['keb']); ?></td>
                            <td><?= htmlspecialchars($row['kegiatan']); ?></td>
                            <td><?= htmlspecialchars($row['nk']); ?></td>
                            <td>
                                <a href="../aplikasi/foto/<?= htmlspecialchars($row['foto']); ?>" target="_blank">
                                    <img src="../aplikasi/foto/<?= htmlspecialchars($row['foto']); ?>" style="width: 100px;">
                                </a>
                            </td>
                            <td><?= htmlspecialchars($row['ket']); ?></td>
                            <td>
                                <a href="penanganan_fasih.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Penanganan</a>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $row['id']; ?>">Hapus</button>
                            </td>
                        </tr>
                <?php
                        $no++;
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="8" class="text-center">Data belum ada</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../layout/footer.php'); ?>

<!-- jQuery CDN -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    $(document).on('click', '.delete-btn', function() {
        var id = $(this).data('id');
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                url: 'delete_fasih.php',
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    var result = JSON.parse(response);
                    if (result.success) {
                        $('#row-' + id).remove(); 
                        alert('Data berhasil dihapus.');
                    } else {
                        alert('Gagal menghapus data.');
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                }
            });
        }
    });
</script>
