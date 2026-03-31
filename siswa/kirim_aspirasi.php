<?php
session_start();
include '../db.php';

// cek login siswa
if($_SESSION['status_login'] != true){
    header("Location: ../login.php");
}

// proses kirim aspirasi
if(isset($_POST['kirim'])){
    $nis         = $_SESSION['nis'];
    $id_kategori = $_POST['kategori'];
    $lokasi      = $_POST['lokasi'];
    $ket         = $_POST['ket'];

    $query = mysqli_query($conn,"INSERT INTO input_aspirasi
        (nis, id_kategori, lokasi, ket)
        VALUES ('$nis', '$id_kategori', '$lokasi', '$ket')");

    if($query){
        echo "<script>alert('Aspirasi berhasil dikirim');window.location='kirim_aspirasi.php';</script>";
    } else {
        echo "<script>alert('Aspirasi gagal dikirim: ".mysqli_error($conn)."');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kirim Aspirasi</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<!-- HEADER -->
<header>
    <div class="container">
        <h1>Aspirasi Siswa</h1>
        <a href="dashboardsiswa.php" class="btn-logout">keluar</a>
    </div>
</header>

<!-- MAIN -->
<div class="main">
    <div class="box">

        <h3>Kirim Aspirasi</h3>

        <form method="POST">

            <!-- KATEGORI -->
            <select name="kategori" class="input-control" required>
                <option value="">-- Pilih Kategori --</option>

                <?php
                $kategori = mysqli_query($conn,"SELECT * FROM kategori");
                while($k = mysqli_fetch_array($kategori)){
                ?>

                    <option value="<?php echo $k['id_kategori']; ?>">
                        <?php echo $k['ket_kategori']; ?>
                    </option>

                <?php } ?>
            </select>

            <!-- LOKASI -->
            <input type="text" name="lokasi" class="input-control" placeholder="Lokasi" required>
            <textarea name="ket" class="input-control" placeholder="Keterangan aspirasi" required></textarea>


            <!-- BUTTON -->
            <button type="submit" name="kirim" class="btn"> Kirim Aspirasi </button>

        </form>
    </div>
</div>
</body>
</html>