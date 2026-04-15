<?php
include('layout/header3.php');
?>

<?php
include 'koneksi.php';

$jumlah_pc = 0;
$jumlah_laptop = 0;
$jumlah_ups = 0;
$jumlah_printer = 0;
$jumlah_scaner = 0;

$pc = mysqli_query($koneksi, "SELECT * FROM pc");
if ($pc) {
    $jumlah_pc = mysqli_num_rows($pc);
} else {
    echo "Error fetching PCs: " . mysqli_error($koneksi);
}

$laptop = mysqli_query($koneksi, "SELECT * FROM laptop");
if ($laptop) {
    $jumlah_laptop = mysqli_num_rows($laptop);
} else {
    echo "Error fetching laptops: " . mysqli_error($koneksi);
}

$ups = mysqli_query($koneksi, "SELECT * FROM ups");
if ($ups) {
    $jumlah_ups = mysqli_num_rows($ups);
} else {
    echo "Error fetching UPS: " . mysqli_error($koneksi);
}

$printer = mysqli_query($koneksi, "SELECT * FROM printer");
if ($printer) {
    $jumlah_printer = mysqli_num_rows($printer);
} else {
    echo "Error fetching printers: " . mysqli_error($koneksi);
}

$scaner = mysqli_query($koneksi, "SELECT * FROM scaner");
if ($scaner) {
    $jumlah_scaner = mysqli_num_rows($scaner);
} else {
    echo "Error fetching scaner " . mysqli_error($koneksi);
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

    body {
        font-family: 'Roboto', sans-serif;
        background-image: url('image/back.jpg');
        background-size: cover;
        background-repeat: no-repeat;
        color: #333
        padding: 0;
        line-height: 1.6;
    }

    .dashboard {
        display: flex;
        justify-content: space-around;
        margin: 50px auto;
        gap: 20px;
        flex-wrap: wrap;
    }

    .card {
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        padding: 20px;
        text-align: center;
        width: 250px;
        height: 150px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: scale(1.05);
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.3);
    }

    .card:active {
        transform: scale(0.98);
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.4);
    }

    .bg-warning {
        background-color: #fcefd7;
        color: #7b6440;
    }

    h5 {
        margin-bottom: 10px;
        font-size: 18px;
        font-weight: 600;
    }

    p {
        font-size: 20px;
        font-weight: bold;
        margin: 0;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    a:hover {
        text-decoration: none;
    }

    .home h1 {
        text-align: center;
        color: #fff;
        margin-top: 30px;
        font-size: 48px;
    }

    .aboutbg {
        background: rgba(255, 255, 255, 0.9);
        padding: 40px;
        border-radius: 10px;
    }

    .contactus {
        display: flex;
        justify-content: space-around;
        padding: 20px;
    }

    .contactus div {
        text-align: center;
    }

    .contactus img {
        width: 50px;
        height: 50px;
    }
</style>

<div class="home" id="home">
    <h1>SISTEM LAYANAN TEKNOLOGI INFORMASI</h1>
</div>

<div class="dashboard">
    <a href="pc.php">
    <div class="card bg-primary">
        <i class="glyphicon glyphicon-list-alt"  color: white;></i>
        <h5>Jumlah PC</h5>
        <p><?php echo $jumlah_pc; ?></p>
    </div>
    </a>

    <a href="laptop.php">
    <div class="card bg-warning">
    <i class="glyphicon glyphicon-retweet"></i>
        <h5>Jumlah Laptop</h5>
        <p><?php echo $jumlah_laptop; ?></p>
    </div>
    </a>

    <a href="ups.php">
    <div class="card bg-info">
    <i class="glyphicon glyphicon-info-sign"></i>
        <h5>Jumlah UPS</h5>
        <p><?php echo $jumlah_ups; ?></p>
    </div>
    </a>

    <a href="printer.php">
    <div class="card bg-success">
    <i class="glyphicon glyphicon-ok-circle"></i>
        <h5>Jumlah Printer</h5>
        <p><?php echo $jumlah_printer; ?></p>
    </div>
    </a>

    <a href="scanner.php">
    <div class="card bg-warning">
    <i class="glyphicon glyphicon-list-alt"></i>
        <h5>Jumlah Scanner</h5>
        <p><?php echo $jumlah_scaner; ?></p>
    </div>
    </a>
</div>


<div class="aboutbg" id="aboutus">
    <div class="about-content">
        <div class="about-logo">
            <img src="image/icon.png" alt="logo">
            <h4 class="image-caption">BADAN PUSAT STATISTIK KABUPATEN BANGKA</h4>
        </div>

        <div class="about-text">
            <h1>ABOUT US</h1>
            <p>Web ini dibuat untuk mengumpulkan data mengenai kondisi perangkat Teknologi Informasi (TI) yang digunakan di Badan Pusat Statistika (BPS) Kabupaten Bangka.</p>
            <p>Tujuan utama dari pengumpulan data ini adalah untuk memastikan bahwa semua perangkat TI terinventarisasi dengan baik, termasuk kondisi fisik dan spesifikasi teknisnya. Informasi yang dikumpulkan akan digunakan untuk evaluasi dan perbaikan perangkat, sehingga dapat mendukung operasional BPS dengan lebih efektif.</p>
            <p>Aplikasi ini juga berfungsi menampung pengaduan dan penanganan pengaduan terkait perangkat Teknologi Informasi (TI) di Badan Pusat Statistik Kabupaten Bangka.</p>
            <p>Terima kasih atas partisipasi Anda.</p>
            <br>
        </div>
    </div>
</div>

<div id="contact">
    <h1>CONTACT US</h1>
    <div class="contactus">
        <div class="alamat">
            <p>Address</p>
            <img src="image/alamat.png" alt="address icon">
            <a href="https://maps.google.com/?q=Jl.+Jenderal+Ahmad+Yani,+Jalur+II+Sungailiat,+Kabupaten+Bangka" target="_blank">
            <p>Jl. Jenderal Ahmad Yani</p>
            <p>Jalur II Sungailiat</p> 
            <p>Kabupaten Bangka</p>
            </a>
        </div>

        <div class="telpon">
            <p>Phone</p>
            <img src="image/telpon.png" alt="phone icon">
            <p>T. (0717) 92492</p>
            <p>F. (0717) 92492</p>
        </div>

        <div class="email">
            <p>Email</p>
            <img src="image/email.png" alt="email icon">
            <p>bps1901@bps.go.id</p>
                </div>
            </div>
        </div>
    </body>
</html>