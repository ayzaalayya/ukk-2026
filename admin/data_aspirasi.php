<?php
session_start();
include "../db.php";

/* ambil data + status + feedback */
$query = mysqli_query($conn, "
    SELECT input_aspirasi.*, aspirasi.status, aspirasi.feedback
    FROM input_aspirasi 
    LEFT JOIN aspirasi 
    ON input_aspirasi.id_pelaporan = aspirasi.id_pelaporan
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Aspirasi</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="container2">


<h2>Data Aspirasi Siswa</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Keterangan</th>
        <th>tanggal</th>
        <th>Status</th>
        <th>Feedback Admin</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while($row = mysqli_fetch_assoc($query)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['nis']; ?></td>
        <td><?php echo $row['ket']; ?></td>

        <td>
            <?php echo $row['tanggal']; ?>
        </td>

        <td>
            <?php echo ($row['status']) ? $row['status'] : 'Belum diproses'; ?>
        </td>

        <td>
            <?php echo ($row['feedback']) ? $row['feedback'] : '-'; ?>
        </td>

        <td>
            <a href="feedback.php?id=<?php echo $row['id_pelaporan']; ?>">
                Feedback
            </a>
    </tr>
    <?php } ?>
</table>
<a href="dashboard.php" class="btn1">Kembali</a>
</body>
</html>