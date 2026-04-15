<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BADAN PUSAT STATISTIK</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="index.css">
    <link rel="website icon" type="image/png" href="image/logo.png">
    <style>
     
body {
    margin: 0;
    padding: 0;
    background-color: #99ccff;
}

.navbar {
    background-color: navy; 
    width: 100%;
    margin: 0; 
    padding: 10px 0;
}

.navbar-brand img {
    height: 40px; 
}

.navbar-nav > li > a {
    color: #ffffff; 
    text-decoration: none;
    position: relative;
    padding: 10px 20px;
    border-radius: 5px; 
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.dropdown-menu {
    background-color: navy;
    border: none;
    margin-top: 10px;
    text-align: left;
    display: none;
    list-style: none;
    padding-left: 0;
    border-radius: 5px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); 
}

.dropdown-menu > li {
    margin-bottom: 10px;
}

.dropdown-menu > li > a {
    color: #ffffff; 
    text-decoration: none;
    position: relative;
    padding: 10px 15px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.navbar-nav > li > a:hover, 
.dropdown-menu > li > a:hover {
    background-color: rgba(255, 255, 255, 0.2); 
    transform: scale(1.05); 
}


.navbar-nav > li > a::after,
.dropdown-menu > li > a::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 2px;
    background-color: #ffffff;
    left: 0;
    bottom: -5px;
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.navbar-nav > li > a:hover::after,
.dropdown-menu > li > a:hover::after {
    transform: scaleX(1);
}

.dropdown:hover .dropdown-menu {
    display: block;
}

.navbar-nav {
    float: none;
    display: flex;
    justify-content: space-around;
    width: 100%;
    list-style: none;
}

.navbar-nav > li {
    float: none;
}

.navbtn a {
    color: #ffffff; 
    text-decoration: none;
    font-weight: bold;
    padding: 10px 20px;
    background-color: navy; 
    border-radius: 5px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.navbtn a:hover {
    background-color: #1a1a66; 
    transform: scale(1.05);
}

    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
            </div>

            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav">
                    <li><a href="user_index.php">HOME</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            LAYANAN <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="aplikasi/email.php">Permintaan Email</a></li>
                            <li><a href="aplikasi/zoom.php">Pembuatan Zoom</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            PEMASANGAN <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                        <li><a href="perangkat/software.php">Software</a></li>
                            <li><a href="perangkat/hardware.php">Hardware</a></li>
                        </ul>
                    </li>
                    <li><a href="perbaikan/index.php">PERBAIKAN</a></li>
                    <li><a href="aplikasi/fasih.php">FASIH</a></li>
                    <li><a href="ubah_pass.php">UBAH PASSWORD</a></li>
                    <li><a href="index.php">LOGOUT</a></li>

            </div>
        </div>
    </nav>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>