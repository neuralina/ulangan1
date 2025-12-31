<?php
include "koneksi.php";
$id = $_GET['id'];
$judul = $_GET['judul'];
$teks = $_GET['teks'];

$sql = "UPDATE blog SET judul='$judul', teks='$judul', tanggal='$tanggal' WHERE id='$id'";
$query = mysqli_query($koneksi,$sql);

if($query){
    header("location:index.php?update=sukses");
    exit;
}else{
    header("location:index.php?update=gagal");
    exit;
}
?>