<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("location:login.php?pesan=logindulu");
    exit;
}
$sql = "SELECT * FROM blog";
$query = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>BLOG</h1>
    <table border="1">
     <a href="tambah.php">TAMBAH</a>
     <tr>
        <th>ID</th>
        <th>JUDUL</th>
        <th>TEKS</th>
        <th>TANGGAL</th>
        <th>AKSI</th>
     </tr>
     <?php while ($blog=mysqli_fetch_assoc($query)){ ?>
    <tr>
        <td><?=$blog['id']?></td>
        <td><?=$blog['judul']?></td>
        <td><?=$blog['teks']?></td>
        <td><?=$blog['tanggal']?></td>
        <td>
            <a href="edit.php?id=<?=$blog['id']?>">EDIT</a> |
            <a href="hapus.php?id=<?=$blog['id']?>">HAPUS</a> |
        </td>
    </tr>
     <?php } ?>
    </table>
</body>
</html>
