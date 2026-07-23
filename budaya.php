<?php
include "koneksi.php";

// ===============================
// SEARCH
// ===============================
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn,$_GET['cari']) : "";
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn,$_GET['kategori']) : "";

$sql = "SELECT * FROM budaya WHERE 1";

if($cari!=""){
    $sql .= " AND (
        nama_budaya LIKE '%$cari%' OR
        kategori LIKE '%$cari%' OR
        daerah_asal LIKE '%$cari%'
    )";
}

if($kategori!=""){
    $sql .= " AND kategori='$kategori'";
}

$sql .= " ORDER BY id_budaya DESC";

$data = mysqli_query($conn,$sql);

$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Budaya Papua | Papua Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<style>

body{

font-family:'Poppins',sans-serif;

background:#f5f7fb;

}

/* ====================== */

.hero-small{

height:320px;

background:url('assets/img/papua.jpg') center center/cover;

position:relative;

display:flex;

align-items:center;

justify-content:center;

color:white;

}

.hero-small::before{

content:"";

position:absolute;

left:0;

top:0;

width:100%;

height:100%;

background:rgba(0,0,0,.55);

}

.hero-content{

position:relative;

z-index:2;

text-align:center;

}

.hero-content h1{

font-size:52px;

font-weight:700;

}

.hero-content p{

font-size:18px;

opacity:.95;

}

/* ====================== */

.search-card{

background:white;

margin-top:-60px;

position:relative;

z-index:20;

border-radius:20px;

padding:30px;

box-shadow:0 15px 35px rgba(0,0,0,.08);

}

.section-title{

font-weight:700;

color:#0f766e;

}

</style>

</head>

<body>

<!-- ======================
NAVBAR
====================== -->

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">

🌿 Papua Digital

</a>

<button
class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link"
href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link active"
href="budaya.php">

Budaya

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="galeri.php">

Galeri

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="tentang.php">

Tentang

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="kontak.php">

Kontak

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- ======================
HERO
====================== -->

<section class="hero-small">

<div class="hero-content">

<h1>

Budaya Papua

</h1>

<p>

Menjelajahi kekayaan budaya Papua dalam satu website digital.

</p>

</div>

</section>

<div class="container">

<div class="search-card">

<div class="row align-items-center">

<div class="col-lg-4">

<h3 class="section-title">

Data Budaya

</h3>

<p class="text-muted mb-0">

Total Data :
<b><?= $total ?></b>

</p>

</div>

<div class="col-lg-8">

<form method="GET">

<div class="row g-2">

<div class="col-md-5">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari budaya..."
value="<?= htmlspecialchars($cari) ?>">

</div>

<div class="col-md-4">

<select
name="kategori"
class="form-select">

<option value="">Semua Kategori</option>

<option value="Rumah Adat">Rumah Adat</option>

<option value="Pakaian Adat">Pakaian Adat</option>

<option value="Tarian">Tarian</option>

<option value="Alat Musik">Alat Musik</option>

<option value="Suku">Suku</option>

<option value="Bahasa">Bahasa</option>

</select>

</div>

<div class="col-md-3 d-grid">

<button class="btn btn-success">

<i class="bi bi-search"></i>

Cari

</button>

</div>

</div>

</form>

</div>

</div>

</div>

<br><br>

<div class="row">
<?php

if(mysqli_num_rows($data)>0){

while($row=mysqli_fetch_assoc($data)){

?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="culture-card h-100">

<div class="culture-image">

<img
src="assets/img/<?= $row['gambar']; ?>"
alt="<?= $row['nama_budaya']; ?>">

<div class="culture-overlay">

<span class="badge bg-warning text-dark">

<?= $row['kategori']; ?>

</span>

</div>

</div>

<div class="culture-body">

<h4>

<?= $row['nama_budaya']; ?>

</h4>

<div class="mb-3 text-secondary">

<i class="bi bi-geo-alt-fill text-success"></i>

<?= $row['daerah_asal']; ?>

</div>

<p>

<?= substr(strip_tags($row['deskripsi']),0,130); ?>...

</p>

<div class="d-flex justify-content-between align-items-center">

<a
href="detail.php?id=<?= $row['id_budaya']; ?>"
class="btn btn-success rounded-pill">

<i class="bi bi-book"></i>

Lihat Detail

</a>

<div class="text-warning">


</div>

</div>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="col-12">

<div class="alert alert-warning text-center p-5">

<h3>

<i class="bi bi-search"></i>

Data Tidak Ditemukan

</h3>

<p class="mb-0">

Silakan gunakan kata kunci lain.

</p>

</div>

</div>

<?php } ?>

</div>

<br><br>

<section class="py-5">

<div class="row text-center">

<div class="col-lg-4">

<div class="info-box">

<i class="bi bi-bank display-4 text-success"></i>

<h4 class="mt-3">

Budaya Asli Papua

</h4>

<p>

Seluruh data berasal dari budaya Papua yang telah didokumentasikan.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="info-box">

<i class="bi bi-images display-4 text-success"></i>

<h4 class="mt-3">

Galeri Lengkap

</h4>

<p>

Setiap budaya dilengkapi gambar dan deskripsi.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="info-box">

<i class="bi bi-globe-asia-australia display-4 text-success"></i>

<h4 class="mt-3">

Pelestarian Digital

</h4>

<p>

Media digital sebagai sarana pelestarian budaya Papua.

</p>

</div>

</div>

</section>
<!-- ===========================
FOOTER PREMIUM
=========================== -->

<footer class="bg-dark text-white pt-5 pb-3 mt-5">

<div class="container">

<div class="row">

<div class="col-lg-4 mb-4">

<h3 class="fw-bold text-success">

🌿 Papua Digital

</h3>

<p>

Website Informasi Etnografi Papua Digital sebagai media
pelestarian budaya Papua melalui teknologi digital.

</p>

</div>

<div class="col-lg-4 mb-4">

<h5 class="mb-3">

Menu

</h5>

<ul class="list-unstyled">

<li><a href="index.php" class="text-white text-decoration-none">Home</a></li>

<li><a href="budaya.php" class="text-white text-decoration-none">Budaya</a></li>

<li><a href="galeri.php" class="text-white text-decoration-none">Galeri</a></li>

<li><a href="tentang.php" class="text-white text-decoration-none">Tentang</a></li>

<li><a href="kontak.php" class="text-white text-decoration-none">Kontak</a></li>

</ul>

</div>

<div class="col-lg-4 mb-4">

<h5 class="mb-3">

Kontak

</h5>

<p>

<i class="bi bi-geo-alt-fill"></i>

Papua, Indonesia

</p>

<p>

<i class="bi bi-envelope-fill"></i>

papuadigital@email.com

</p>

<p>

<i class="bi bi-telephone-fill"></i>

+62 812-3456-7890

</p>

</div>

</div>

<hr>

<div class="text-center">

© 2026 Papua Digital | Website Informasi Etnografi Papua Digital

</div>

</div>

</footer>

<!-- Tombol Scroll -->

<button
id="toTop"
class="btn btn-success rounded-circle shadow">

<i class="bi bi-arrow-up"></i>

</button>

<style>

#toTop{

position:fixed;

right:25px;

bottom:25px;

width:50px;

height:50px;

display:none;

z-index:999;

}

footer a:hover{

color:#ffc107!important;

}

</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// Scroll Button

let btn=document.getElementById("toTop");

window.onscroll=function(){

if(document.documentElement.scrollTop>250){

btn.style.display="block";

}else{

btn.style.display="none";

}

}

btn.onclick=function(){

window.scrollTo({

top:0,

behavior:"smooth"

});

}

// Animasi Card

let cards=document.querySelectorAll(".culture-card");

cards.forEach((card,index)=>{

card.style.opacity="0";

card.style.transform="translateY(40px)";

setTimeout(()=>{

card.style.transition=".6s";

card.style.opacity="1";

card.style.transform="translateY(0)";

},index*150);

});

</script>

</body>

</html>
