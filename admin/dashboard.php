<?php
    session_start();
    if($_SESSION['status_login'] != true){
        echo'<script>window.location="login.php"</script>';
        
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aspirasisiswa</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!--header-->
    <header>
        <div class="header">
            <div class="container">
            <h2><a href="dashboard.php">Aspirasi Siswa</a></h2>
            <ul>
                <li><a href="../keluar.php" class="btn-logout">keluar</a></li>
                <li><a href="data_aspirasi.php" class="btn-logout">data aspirasi</a></li>
            </ul>
        </div>
    </header>
    <div class="main">
        <div class="box">
        <h3>Selamat Datang</h3>

        <div class="dashboard-menu">

        <div class="box-menu">
        <h4>admin</h4>
        <p>selamat datang di dashboard admin</p>
        </div>
<!-- content -->
    </div>
</div>




</body>
</html>

    
    
