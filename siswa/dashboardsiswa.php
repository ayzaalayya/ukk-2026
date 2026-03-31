<?php
session_start();
if($_SESSION['status_login']!=true){
    header("location:../login.php");
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>dashboard siswa</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <header>
            <div class="container">
                <h2>Dashboard Siswa</h2>
                <a href="../keluar.php" class="btn-logout">Keluar</a>
            </div>
        </header>

        <div class="main">
        <div class="box">
        <h3>Welcome</h3>
        <p>Silahkan Pilih Menu Di Bawah Ini</p>

        <div class="dashboard-menu">

        <div class="box-menu">
        <h4>Kirim Aspirasi</h4>
        <p>Kirim aspirasi atau keluhan anda disini</p>
        <a href="kirim_aspirasi.php"  class="btn-box">Buka</a>
        </div>

        <div class="box-menu">
        <h4>History Aspirasi</h4>
        <p>Lihat aspirasi yang telah dikirim</p>
        <a href="histori.php" class="btn-box">Buka</a>
        </div>
</div>
</div>
</div>

    </body>
</html>
