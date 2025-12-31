<?php
include "koneksi.php";
$sql = "SELECT * FROM blog";
$query = mysqli_query($koneksi,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            padding: 25px;
        }
        h3 {
            color: green;
        }
        span{
            color: red;
        }
    </style>
</head>
<body>
    <h1>BLOG SAYA</h1>
    <hr>

    <?php while($blog=mysqli_fetch_assoc($query)) { ?>
    <h3><?= $blog['judul']?></h3>
    <span><?= $blog['tanggal']?></span>
    <p><?= $blog['teks']?></p>
   <?php } ?>
</body>
</html>
