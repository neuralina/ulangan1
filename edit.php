<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("location:login.php?pesan=logindulu");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM blog WHERE id='$id'";
$query = mysqli_query($koneksi, $sql);

while ($blog=mysqli_fetch_assoc($query)){ ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>TAMBAH</h1>
    <form action="proses_tambah.php" method="get">
    <label for="">JUDUL</label><br>
    <input type="text" name="judul" id="" value="<?=$blog['judul']?>"><br>
    <label for="">TEKS</label><br>
    <textarea name="teks" id="" cols="30" rows="10" <?=$blog['teks']?>></textarea><br>
    <label for="">TANGGAL</label><br>
    <input type="date" name="tanggal" id="" value="<?=$blog['tanggal']?>"><br>
    <input type="submit" value="UPDATE"><br>
    </form>
</body>
</html>
<?php } ?>