<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("location:login.php?pesan=logindulu");
    exit;
}
$judul=$_GET['judul'];
$teks=$_GET['teks'];
$tanggal=$_GET['tanggal'];

$sql ="INSERT INTO blog (judul,teks,tanggal) VALUES ('$judul','$teks','$tanggal')";

$query=mysqli_query($koneksi,$sql);

if($query){
    header("location:index.php?simpan=sukses");
    exit;
}else{
    header("location:index.php?simpan=gagal");
    exit;
}

?>
