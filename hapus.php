<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("location:login.php?pesan=logindulu");
    exit;
}
$id = $_GET['id'];

$sql = "DELETE FROM blog WHERE id= '$id'";
$query = mysqli_query($koneksi,$sql);

if($query){
    header ("location:index.php?hapus=sukses");
    exit;
}else{
    header ("location:index.php?hapus=gagal");
    exit;
}
?>