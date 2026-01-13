
<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("location:login.php?pesan=logindulu");
    exit;
}
$title = $_POST['judul'];
$description = $_POST['description'];
$id_category = $_POST['id_category'];
$status = $_POST['status'];
$id_user = "1";

$sql ="INSERT INTO todo (title,description,id_category) VALUES ('$title','$description','$id_category','$status')";
$query=mysqli_query($koneksi,$sql);

if($query){
    header("location:index.php?simpan=sukses");
    exit;
}else{
    header("location:index.php?simpan=gagal");
    exit;
}

?>