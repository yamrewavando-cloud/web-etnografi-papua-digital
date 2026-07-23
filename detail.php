<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM budaya WHERE id_budaya='$id'");

$row = mysqli_fetch_assoc($data);

if(!$row){
    die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $row['nama_budaya']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">

<div class="container">

<a class="navbar-brand" href="index.php">
🌿 Papua Digital
</a>

<div class="ms-auto">

<a href="budaya.php" class="btn btn-outline-light rounded-pill">

← Kembali

</a>

</div>

</div>

</nav>

<section class="py-5">

<div class="container">

<div class="row">

<div class="col-lg-6">

<img src="assets/img/<?= $row['gambar']; ?>" class="img-fluid rounded shadow">

</div>

<div class="col-lg-6">

<h1 class="fw-bold text-success">

<?= $row['nama_budaya']; ?>

</h1>

<hr>

<p>

<strong>Kategori :</strong>

<?= $row['kategori']; ?>

</p>

<p>

<strong>Daerah Asal :</strong>

<?= $row['daerah_asal']; ?>

</p>

<p>

<strong>Deskripsi :</strong>

</p>

<p style="text-align:justify; line-height:30px;">

<?= $row['deskripsi']; ?>

</p>

<a href="budaya.php" class="btn btn-success rounded-pill mt-3">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</div>

</div>

</div>

</section>

<footer>

<div class="container text-center">

<h3>🌿 Papua Digital</h3>

<p>Website Informasi Etnografi Papua Digital</p>

</div>

</footer>

</body>

</html>