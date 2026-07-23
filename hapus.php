<?php

include "../koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM budaya WHERE id_budaya='$id'");

$d=mysqli_fetch_assoc($data);

if(file_exists("../assets/img/".$d['gambar'])){

unlink("../assets/img/".$d['gambar']);

}

mysqli_query($conn,"DELETE FROM budaya WHERE id_budaya='$id'");

header("Location:dashboard.php");

?>