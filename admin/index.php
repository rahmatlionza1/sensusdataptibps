<?php include '../layout/header1.php'; ?>


<?php
include '../koneksi.php';
?>


<div class="container">
    <div class="alert alert-info text-center">
        <h4 style="margin-bottom: 0px">SELAMAT DATANG DI <b>BADAN PUSAT SATATISTIK BANGKA</b></h4>
    </div>


    <div class="panel">
        <div class="panel-heading">
            <h4>Dashboard</h4>
        </div>
        <div class="panel-body">


            <div class="row">
                <div class="col-md-3">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-user"></i>
                                <span class="pull-right">
                                    <?php
                                    $pc = mysqli_query($koneksi,"select * from pc");
                                    echo mysqli_num_rows($pc);
                                    ?>
                                </span>
                            </h1>
                            Jumlah PC
                        </div>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-retweet"></i>
                                <span class="pull-right">


                                    <?php
                                     $laptop = mysqli_query($koneksi,"select * from laptop");
                                     echo mysqli_num_rows($laptop);
                                    ?>
                                    </span>
                                </h1>
                                Jumlah Laptop
                            </div>
                        </div>
                    </div>
    
    
                    <div class="col-md-3">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-info-sign"></i>
                                    <span class="pull-right">
    
    
                                        <?php
                                        $ups = mysqli_query($koneksi,"select * from ups");
                                        echo mysqli_num_rows($ups);
                                        ?>
                                    </span>
                                </h1>
                                Jumlah UPS
                            </div>
                        </div>
                    </div>
    
    
                    <div class="col-md-3">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-ok-circle"></i>
                                    <span class="pull-right">
    
    
                                        <?php
                                          $printer = mysqli_query($koneksi,"select * from printer");
                                          echo mysqli_num_rows($printer);
                                        ?>
                                    </span>
                                </h1>
                                Jumlah Printer
                            </div>
                        </div>
                    </div>
                </div>

    
            </div>
        </div>
    