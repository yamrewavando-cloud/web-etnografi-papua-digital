<?php
include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM budaya");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Galeri Papua</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">

<div class="container">

<a class="navbar-brand">

🌿 Papua Digital

</a>

<div class="ms-auto">

<a href="index.php" class="btn btn-outline-light rounded-pill">

Home

</a>

</div>

</div>

</nav>

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h1 class="section-title">

Galeri Budaya Papua

</h1>

<p>

Kumpulan dokumentasi budaya Papua.

</p>

</div>

<div class="row">

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<div class="col-md-4 mb-4">

<div class="gallery-card">

<img src="assets/img/<?php echo $row['gambar']; ?>">

<div class="p-3 text-center">

<h4>

<?php echo $row['nama_budaya']; ?>

</h4>

<p>

<?php echo $row['kategori']; ?>

</p>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<footer>

<div class="container text-center">

<h3>

🌿 Papua Digital

</h3>

<p>

Website Informasi Etnografi Papua Digital

</p>

</div>

</footer>

</body>

</html>