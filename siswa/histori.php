<?php
session_start();
include '../db.php';

if(!isset($_SESSION['status_login'])){
    header("Location: ../login.php");
}

$nis = $_SESSION['nis'];

// $data = mysqli_query($conn,"SELECT * FROM input_aspirasi WHERE nis='$nis 
//     LEFT JOIN aspirasi 
//     ON input_aspirasi.id_pelaporan = aspirasi.id_pelaporan'");

$data = mysqli_query($conn, "SELECT * FROM input_aspirasi
    LEFT JOIN aspirasi
    ON input_aspirasi.id_pelaporan = aspirasi.id_pelaporan
    WHERE input_aspirasi.nis = '$nis'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Histori Aspirasi</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header>
    <div class="container">
        <h2>Histori Aspirasi</h2>
        <a href="dashboardsiswa.php" class="btn-logout">Keluar</a>
    </div>
</header>

<div class="main">
<div class="box">

<h3>Daftar Aspirasi</h3>

<table border="1" width="100%" cellspacing="0">

<tr>
<th>No</th>
<th>Lokasi</th>
<th>Keterangan</th>
<th>status</th>
<th>feedback</th>
</tr>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $row['lokasi']; ?></td>
<td><?php echo $row['ket']; ?></td>
<td>
    <?php
    echo !empty($row['status']) ? $row['status'] : "belum diproses";
    ?></td>
<td>
    <?php
    echo !empty($row['feedback']) ? $row['feedback'] : "-";
    ?></td>
</td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>