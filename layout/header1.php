<!DOCTYPE html>
<html>
<head>
<title>BADAN PUSAT STATISTIK BANGKA</title>
<link rel="stylesheet" type="text/css" href="../assets1/css/bootstrap.css">
<script type="text/javascript" src="../assets1/js/jquery.js"></script>
<script type="text/javascript" src="../assets1/js/bootstrap.js"></script>
</head>
<body style="background: #f0f0f0">


<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['status'] != "login") {
    header("Location: ../index.php?pesan=belum_login"); 
    exit();
}
?>

<nav class="navbar navbar-inverse" style="border-radius: 0px">
<div class="container-fluid">
<div class="navbar-header">
<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" ariaexpanded="false">
<span class="sr-only">Toggle navigation</span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
</button>
<a class="navbar-brand" href="index.php">DATA SENSUS</a>
</div>
<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
<ul class="nav navbar-nav">
<li class="active"><a href="../admin/index.php"><i class="glyphicon glyphicon-home"></i> Dashboard</a></li>



<li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
<i class="glyphicon glyphicon-user"></i> Penanganan <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a><i class="glyphicon glyphicon-list-alt"></i> Pemasangan</a>
<ul class="sub-menu">
<li><a href="../admin/penanganans.php"><i class="glyphicon glyphicon-list-alt"></i> Sofware</a>
<li><a href="../admin/penangananh.php"><i class="glyphicon glyphicon-list-alt"></i> Hardware</a></li>
</ul>
</li>
<li><a href="../admin/penangananp.php"><i class="glyphicon glyphicon-list-alt"></i> Perbaikan</a>
</li>
<li><a href="../admin/penangananf.php"><i class="glyphicon glyphicon-list-alt"></i> FASIH</a>
</li>
<li><a href="../admin/penanganane.php"><i class="glyphicon glyphicon-list-alt"></i> EMAIL</a>
</li>
<li><a href="../admin/penangananz.php"><i class="glyphicon glyphicon-list-alt"></i> ZOOM</a>
</li>
</ul>


<li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
<i class="glyphicon glyphicon-random"></i> Kondisi <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a href="../pc/index.php"><i class="glyphicon glyphicon-random"></i> PC</a></li>
<li><a href="../laptop/index.php"><i class="glyphicon glyphicon-random"></i> Laptop</a></li>
<li><a href="../ups/index.php"><i class="glyphicon glyphicon-random"></i> UPS</a></li>
<li><a href="../printer/index.php"><i class="glyphicon glyphicon-random"></i> Printer</a></li>
<li><a href="../scanner/index.php"><i class="glyphicon glyphicon-random"></i> Scanner</a></li>
</ul>
</li>

<ul class="dropdown-menu">
<li><a href="../admin/gantipassword.php"><i class="glyphicon glyphicon-lock"></i> Ganti Password</a></li>
</ul>
</li>

<li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
<i class="glyphicon glyphicon-list-alt"></i> Layanan <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a><i class="glyphicon glyphicon-list-alt"></i> Pemasangan</a>
<ul class="sub-menu">
<li><a href="../admin/software.php"><i class="glyphicon glyphicon-list-alt"></i> Sofware</a>
<li><a href="../admin/hardware.php"><i class="glyphicon glyphicon-list-alt"></i> Hardware</a></li>
</ul>
</li>
<li><a href="../admin/perbaikan.php"><i class="glyphicon glyphicon-list-alt"></i> Perbaikan</a>
</li>
<li><a href="../admin/fasih.php"><i class="glyphicon glyphicon-list-alt"></i> FASIH</a>
</li>
<li><a href="../admin/email.php"><i class="glyphicon glyphicon-list-alt"></i> EMAIL</a>
</li>
<li><a href="../admin/zoom.php"><i class="glyphicon glyphicon-list-alt"></i> ZOOM</a>
</li>
</ul>
<li><a href="../admin/pass.php"><i class="glyphicon glyphicon-lock"></i>Password</a></li>
<li><a href="../index.php"><i class="glyphicon glyphicon-log-out"></i> Log Out</a></li>
</ul>
<ul class="nav navbar-nav navbar-right">
<li><p class="navbar-text">Halo, <b> <?php echo $_SESSION['admin']; ?></b> !</p></li>
</ul>
</div>
</div>
</nav>