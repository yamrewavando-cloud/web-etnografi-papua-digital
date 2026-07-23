<?php
include "koneksi.php";

$totalBudaya = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM budaya"));

$data = mysqli_query($conn,"
SELECT *
FROM budaya
ORDER BY id_budaya DESC
LIMIT 6
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Papua Digital | Website Informasi Etnografi Papua

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- ===========================
NAVBAR
=========================== -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">

<div class="container">

<a
class="navbar-brand fw-bold"
href="index.php">

🌿 Papua Digital

</a>

<button
class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">

<a
class="nav-link active"
href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="budaya.php">

Budaya

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="galeri.php">

Galeri

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="tentang.php">

Tentang

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
href="kontak.php">

Kontak

</a>

</li>

<li class="nav-item ms-lg-3">

<a
href="login.php"
class="btn btn-warning rounded-pill px-4">

<i class="bi bi-person-lock"></i>

Login Admin

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- ===========================
HERO
=========================== -->

<section class="hero">

<div class="overlay"></div>

<div class="container hero-content text-center">

<span class="hero-subtitle">

Selamat Datang di

</span>

<h1>

WEBSITE INFORMASI

<br>

ETNOGRAFI PAPUA DIGITAL

</h1>

<p>

Mengenalkan, mendokumentasikan, dan melestarikan
kekayaan budaya Papua melalui teknologi digital.

</p>

<div class="mt-4">

<a
href="budaya.php"
class="btn btn-warning btn-lg rounded-pill px-4 me-2">

<i class="bi bi-compass-fill"></i>

Jelajahi Budaya

</a>

<a
href="galeri.php"
class="btn btn-outline-light btn-lg rounded-pill px-4">

<i class="bi bi-images"></i>

Galeri

</a>

</div>

</div>

</section>
<!-- ===========================
STATISTIK
=========================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">

Statistik Papua Digital

</h2>

<p class="text-muted">

Ringkasan data budaya yang telah terdokumentasi.

</p>

</div>

<div class="row g-4">

<div class="col-md-3">

<div class="stat-card">

<i class="bi bi-bank2"></i>

<h2 class="counter"><?= $totalBudaya ?></h2>

<p>Total Budaya</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<i class="bi bi-people-fill"></i>

<h2>250+</h2>

<p>Suku Papua</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<i class="bi bi-house-fill"></i>

<h2>30+</h2>

<p>Rumah Adat</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<i class="bi bi-images"></i>

<h2>500+</h2>

<p>Galeri Budaya</p>

</div>

</div>

</div>

</div>

</section>

<!-- ===========================
TENTANG PAPUA DIGITAL
=========================== -->

<section class="py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<img
src="assets/img/papua.jpg"
class="img-fluid rounded-4 shadow">

</div>

<div class="col-lg-6">

<span class="text-success fw-bold">

Tentang Website

</span>

<h2 class="section-title mt-2">

Melestarikan Budaya Papua Melalui Teknologi Digital

</h2>

<p class="text-muted mt-4">

Website Informasi Etnografi Papua Digital merupakan media
informasi yang bertujuan mendokumentasikan berbagai budaya
Papua, mulai dari rumah adat, pakaian adat, tarian, alat musik,
hingga tradisi masyarakat secara digital.

</p>

<p class="text-muted">

Melalui website ini masyarakat dapat mengenal budaya Papua
dengan lebih mudah, sekaligus menjadi media pembelajaran dan
pelestarian budaya bagi generasi mendatang.

</p>

<a
href="tentang.php"
class="btn btn-success rounded-pill px-4 mt-3">

<i class="bi bi-arrow-right-circle"></i>

Selengkapnya

</a>

</div>

</div>

</div>

</section>
<!-- ===========================
BUDAYA TERBARU
=========================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-5">

<div>

<h2 class="section-title">

Budaya Terbaru

</h2>

<p class="text-muted">

Koleksi budaya Papua yang telah didokumentasikan.

</p>

</div>

<div>

<a
href="budaya.php"
class="btn btn-success rounded-pill px-4">

<i class="bi bi-grid"></i>

Lihat Semua

</a>

</div>

</div>

<div class="row g-4">

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<div class="col-lg-4 col-md-6">

<div class="culture-card h-100">

<div class="overflow-hidden">

<img
src="assets/img/<?= $row['gambar']; ?>"
alt="<?= $row['nama_budaya']; ?>">

</div>

<div class="p-4">

<div class="d-flex justify-content-between align-items-center mb-3">

<span class="badge bg-success">

<?= $row['kategori']; ?>

</span>

<small class="text-muted">

<i class="bi bi-geo-alt-fill"></i>

<?= $row['daerah_asal']; ?>

</small>

</div>

<h4>

<?= $row['nama_budaya']; ?>

</h4>

<p>

<?= substr(strip_tags($row['deskripsi']),0,120); ?>...

</p>

<div class="d-flex justify-content-between align-items-center mt-4">

<a
href="detail.php?id=<?= $row['id_budaya']; ?>"
class="btn btn-success rounded-pill">

<i class="bi bi-book"></i>

Lihat Detail

</a>

<span class="text-warning">


</span>

</div>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</section>
<!-- ===========================
MENGAPA PAPUA DIGITAL
=========================== -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<span class="text-success fw-bold">

Keunggulan Website

</span>

<h2 class="section-title">

Mengapa Memilih Papua Digital?

</h2>

<p class="text-muted">

Website modern untuk mengenal budaya Papua secara digital.

</p>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="stat-card h-100">

<div class="mb-3">

<i class="bi bi-book-half display-4 text-success"></i>

</div>

<h4>

Informasi Lengkap

</h4>

<p>

Berisi informasi budaya Papua yang lengkap dan mudah dipahami.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat-card h-100">

<div class="mb-3">

<i class="bi bi-images display-4 text-success"></i>

</div>

<h4>

Galeri Budaya

</h4>

<p>

Menampilkan dokumentasi gambar budaya Papua berkualitas tinggi.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat-card h-100">

<div class="mb-3">

<i class="bi bi-phone display-4 text-success"></i>

</div>

<h4>

Responsive

</h4>

<p>

Nyaman diakses menggunakan komputer maupun smartphone.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="stat-card h-100">

<div class="mb-3">

<i class="bi bi-globe-asia-australia display-4 text-success"></i>

</div>

<h4>

Pelestarian Budaya

</h4>

<p>

Membantu melestarikan budaya Papua melalui media digital.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- ===========================
CALL TO ACTION
=========================== -->

<section class="py-5 bg-success text-white">

<div class="container text-center">

<h2 class="fw-bold mb-3">

Mari Mengenal Budaya Papua Lebih Dekat

</h2>

<p class="mb-4">

Temukan rumah adat, tarian, alat musik, pakaian adat,
upacara adat, dan berbagai budaya Papua lainnya.

</p>

<a
href="budaya.php"
class="btn btn-warning btn-lg rounded-pill px-5">

<i class="bi bi-arrow-right-circle-fill"></i>

Jelajahi Sekarang

</a>

</div>

</section>
<!-- ===========================
FOOTER
=========================== -->

<footer class="mt-0">

<div class="container">

<div class="row">

<div class="col-lg-4 mb-4">

<h3 class="fw-bold">

🌿 Papua Digital

</h3>

<p class="mt-3">

Website Informasi Etnografi Papua Digital yang bertujuan
mengenalkan serta melestarikan budaya Papua melalui teknologi.

</p>

</div>

<div class="col-lg-2 mb-4">

<h5>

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

<div class="col-lg-3 mb-4">

<h5>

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

<div class="col-lg-3">

<h5>

Ikuti Kami

</h5>

<div class="mt-3">

<a href="#" class="btn btn-outline-light rounded-circle me-2">

<i class="bi bi-facebook"></i>

</a>

<a href="#" class="btn btn-outline-light rounded-circle me-2">

<i class="bi bi-instagram"></i>

</a>

<a href="#" class="btn btn-outline-light rounded-circle me-2">

<i class="bi bi-youtube"></i>

</a>

</div>

</div>

</div>

<hr class="border-light">

<div class="text-center">

<p class="mb-0">

© 2026 Papua Digital | Website Informasi Etnografi Papua Digital

</p>

</div>

</div>

</footer>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ============================
// Navbar Scroll Effect
// ============================

window.addEventListener("scroll",function(){

let navbar=document.querySelector(".custom-navbar");

if(window.scrollY>50){

navbar.classList.add("scrolled");

}else{

navbar.classList.remove("scrolled");

}

});

// ============================
// Counter Animation
// ============================

document.querySelectorAll(".counter").forEach(counter=>{

const target=+counter.innerText;

counter.innerText="0";

const updateCounter=()=>{

const current=+counter.innerText;

const increment=Math.ceil(target/40);

if(current<target){

counter.innerText=current+increment;

setTimeout(updateCounter,30);

}else{

counter.innerText=target;

}

};

updateCounter();

});

// ============================
// Smooth Fade
// ============================

window.onload=function(){

document.body.style.opacity="0";

document.body.style.transition="opacity .8s";

setTimeout(function(){

document.body.style.opacity="1";

},100);

};

</script>

</body>

</html>