<?php

include "koneksi.php";
$id_user = 1;
$title = $_GET['title'];
$description = $_GET['description'];
$category = $_GET['category'];

$sql = "INSERT INTO todo (id_user,title,description,category,status) VALUES
('$id_user','$title','$description','$category')";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:index.php?simpan=dadi");
    exit;
}else{
    header("location:index.php?simpan=gagal");
    exit;
}

?>