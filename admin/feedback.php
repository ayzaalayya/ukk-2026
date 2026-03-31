<?php
session_start();
include "../db.php";

/* ambil id dari link */
if(!isset($_GET['id'])){
    echo "ID tidak ditemukan";
    exit();
}

$id = $_GET['id'];

/* kalau tombol simpan ditekan */
if(isset($_POST['simpan'])){

    $id = $_POST['id_pelaporan'];
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];

    /* cek apakah sudah ada di tabel aspirasi */
    $cek = mysqli_query($conn,"SELECT * FROM aspirasi WHERE id_pelaporan='$id'");

    if(mysqli_num_rows($cek) > 0){

        /* update */
        mysqli_query($conn,"UPDATE aspirasi  SET status='$status', feedback='$feedback' WHERE id_pelaporan='$id' ");

    }else{
        /* insert */
        mysqli_query($conn,"INSERT INTO aspirasi (id_pelaporan,status,feedback) VALUES ('$id','$status','$feedback') ");
    }

    echo "<script> alert('Feedback berhasil disimpan');
     window.location='data_aspirasi.php'; </script>";
}

/* ambil data aspirasi */
$data = mysqli_query($conn,"SELECT * FROM input_aspirasi WHERE id_pelaporan='$id'");

$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback Aspirasi</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container2">
<h2>Feedback Aspirasi</h2>


<form method="POST">

<input type="hidden" name="id_pelaporan" value="<?php echo $d['id_pelaporan']; ?>">

<div class="form-group">
<label>NIS</label>
<input type="text" value="<?php echo $d['nis']; ?>" readonly>
</div>

<div class="form-group">
<label>Keterangan</label>
<textarea readonly><?php echo $d['ket']; ?></textarea>
</div>

<div class="form-group">
<label>Status</label>
<select name="status">
<option value="proses">Proses</option>
<option value="selesai">Selesai</option>
</select>
</div>

<div class="form-group">
<label>Feedback</label>
<textarea name="feedback"></textarea>
</div>

<button type="submit" name="simpan" class="btn">Simpan</button>

</form>

<br>

<a href="data_aspirasi.php" class="btn1">Kembali</a>

</div>

</body>
</html>