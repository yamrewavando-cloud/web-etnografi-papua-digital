<?php
session_start();
include "../koneksi.php";

// ==========================
// CEK LOGIN
// ==========================
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

// ==========================
// STATISTIK
// ==========================
$totalBudaya = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM budaya"));
$totalKategori = mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT kategori FROM budaya"));
$totalGambar = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM budaya WHERE gambar <> ''"));
$totalAdmin = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM admin"));

$update = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT created_at
FROM budaya
ORDER BY created_at DESC
LIMIT 1
"));

$data = mysqli_query($conn,"
SELECT *
FROM budaya
ORDER BY id_budaya DESC
");

$grafik = mysqli_query($conn,"
SELECT kategori, COUNT(*) AS jumlah
FROM budaya
GROUP BY kategori
");

$label = [];
$value = [];

while($g = mysqli_fetch_assoc($grafik)){
    $label[] = $g['kategori'];
    $value[] = $g['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
background:#eef3f8;
font-family:'Segoe UI',sans-serif;
}

.sidebar{
position:fixed;
left:0;
top:0;
width:250px;
height:100vh;
background:#0f766e;
padding:25px;
overflow:auto;
}

.sidebar h3{
color:#fff;
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
padding:12px;
color:#fff;
text-decoration:none;
border-radius:10px;
margin-bottom:10px;
transition:.3s;
}

.sidebar a:hover{
background:#fff;
color:#0f766e;
}

.content{
margin-left:270px;
padding:30px;
}

.card-stat{
border:none;
border-radius:18px;
padding:25px;
color:white;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.3s;
}

.card-stat:hover{
transform:translateY(-5px);
}

.table th{
background:#0f766e;
color:white;
}

.search-box{
background:#fff;
padding:20px;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.btn{
border-radius:30px;
}

.preview{
cursor:pointer;
border-radius:10px;
object-fit:cover;
transition:.3s;
}

.preview:hover{
transform:scale(1.08);
}

</style>

</head>

<body>

<div class="sidebar">

<h3>🌿 Papua Digital</h3>

<a href="dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="tambah.php">
<i class="bi bi-plus-circle"></i>
Tambah Budaya
</a>

<a href="export_excel.php">
<i class="bi bi-file-earmark-excel"></i>
Export Excel
</a>

<a href="export_pdf.php">
<i class="bi bi-file-earmark-pdf"></i>
Export PDF
</a>

<a href="../index.php">
<i class="bi bi-globe"></i>
Lihat Website
</a>

<a href="../logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">
Dashboard Admin Papua Digital
</h2>

<button class="btn btn-dark" id="darkMode">
🌙 Dark Mode
</button>

</div>

<div class="row g-3">

<div class="col-md-3">

<div class="card-stat bg-primary">

<h6>Total Budaya</h6>

<h2><?= $totalBudaya ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card-stat bg-success">

<h6>Total Kategori</h6>

<h2><?= $totalKategori ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card-stat bg-warning text-dark">

<h6>Total Gambar</h6>

<h2><?= $totalGambar ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card-stat bg-danger">

<h6>Total Admin</h6>

<h2><?= $totalAdmin ?></h2>

</div>

</div>

</div>

<br>
<!-- ==========================
SEARCH & FILTER
========================== -->

<div class="search-box mb-4">

<form method="GET">

<div class="row">

<div class="col-md-5">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari budaya..."
value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">

</div>

<div class="col-md-4">

<select
name="kategori"
class="form-select">

<option value="">Semua Kategori</option>

<?php
$kategori = mysqli_query($conn,"SELECT DISTINCT kategori FROM budaya ORDER BY kategori");

while($k=mysqli_fetch_assoc($kategori)){
?>

<option
value="<?= $k['kategori']; ?>"
<?= (isset($_GET['kategori']) && $_GET['kategori']==$k['kategori']) ? "selected" : ""; ?>>

<?= $k['kategori']; ?>

</option>

<?php } ?>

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

<!-- ==========================
MENU AKSI
========================== -->

<div class="mb-4">

<a href="tambah.php" class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Tambah Budaya

</a>

<a href="export_excel.php" class="btn btn-success">

<i class="bi bi-file-earmark-excel"></i>

Export Excel

</a>

<a href="export_pdf.php" class="btn btn-danger">

<i class="bi bi-file-earmark-pdf"></i>

Export PDF

</a>

<span class="badge bg-secondary float-end mt-2">

Update :
<?= isset($update['created_at']) ? date('d M Y',strtotime($update['created_at'])) : "-" ?>

</span>

</div>

<!-- ==========================
TABEL DATA
========================== -->

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

<i class="bi bi-table"></i>

Data Budaya Papua

</h5>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle" id="budayaTable">

<thead>

<tr>

<th>No</th>

<th>Gambar</th>

<th>Nama Budaya</th>

<th>Kategori</th>

<th>Daerah Asal</th>

<th>Tanggal</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$query = "SELECT * FROM budaya WHERE 1";

if(!empty($_GET['cari'])){
$cari = mysqli_real_escape_string($conn,$_GET['cari']);
$query .= " AND nama_budaya LIKE '%$cari%'";
}

if(!empty($_GET['kategori'])){
$kat = mysqli_real_escape_string($conn,$_GET['kategori']);
$query .= " AND kategori='$kat'";
}

$query .= " ORDER BY id_budaya DESC";

$result = mysqli_query($conn,$query);

while($d=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?= $no++; ?></td>

<td>

<?php if($d['gambar']!=""){ ?>

<img
src="../assets/img/<?= $d['gambar']; ?>"
class="preview"
width="90"
height="70">

<?php }else{ ?>

-

<?php } ?>

</td>

<td>

<b><?= $d['nama_budaya']; ?></b>

<br>

<small class="text-muted">

<?= substr(strip_tags($d['deskripsi']),0,60); ?>...

</small>

</td>

<td>

<span class="badge bg-success">

<?= $d['kategori']; ?>

</span>

</td>

<td>

<?= $d['daerah_asal']; ?>

</td>

<td>

<?= date("d-m-Y",strtotime($d['created_at'])) ?>

</td>

<td>

<a
href="edit.php?id=<?= $d['id_budaya']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<a
href="hapus.php?id=<?= $d['id_budaya']; ?>"
onclick="return confirm('Yakin ingin menghapus data?')"
class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<br>
<!-- ==========================
GRAFIK DAN RINGKASAN
========================== -->

<div class="row mt-4">

<div class="col-lg-8">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">
📊 Statistik Budaya Papua
</h5>

</div>

<div class="card-body">

<canvas id="chartBudaya"></canvas>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

<h5 class="mb-0">
📌 Ringkasan
</h5>

</div>

<div class="card-body">

<ul class="list-group">

<li class="list-group-item d-flex justify-content-between">
<span>Total Budaya</span>
<b><?= $totalBudaya ?></b>
</li>

<li class="list-group-item d-flex justify-content-between">
<span>Total Kategori</span>
<b><?= $totalKategori ?></b>
</li>

<li class="list-group-item d-flex justify-content-between">
<span>Total Gambar</span>
<b><?= $totalGambar ?></b>
</li>

<li class="list-group-item d-flex justify-content-between">
<span>Total Admin</span>
<b><?= $totalAdmin ?></b>
</li>

</ul>

</div>

</div>

</div>

</div>

<!-- ==========================
MODAL PREVIEW GAMBAR
========================== -->

<div class="modal fade" id="previewModal" tabindex="-1">

<div class="modal-dialog modal-lg modal-dialog-centered">

<div class="modal-content">

<div class="modal-header">

<h5 class="modal-title">

Preview Gambar

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body text-center">

<img
id="previewImage"
class="img-fluid rounded">

</div>

</div>

</div>

</div>

<hr>

<footer class="text-center text-secondary mb-3">

© 2026 Website Informasi Etnografi Papua Digital

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ==============================
// CHART
// ==============================

new Chart(document.getElementById("chartBudaya"),{

type:"bar",

data:{

labels:<?= json_encode($label); ?>,

datasets:[{

label:"Jumlah Budaya",

data:<?= json_encode($value); ?>,

borderWidth:1

}]

},

options:{

responsive:true,

plugins:{

legend:{display:false}

},

scales:{

y:{

beginAtZero:true

}

}

}

});

// ==============================
// PREVIEW GAMBAR
// ==============================

const modal=new bootstrap.Modal(document.getElementById("previewModal"));

document.querySelectorAll(".preview").forEach(function(img){

img.onclick=function(){

document.getElementById("previewImage").src=this.src;

modal.show();

}

});

// ==============================
// DARK MODE
// ==============================

const tombol=document.getElementById("darkMode");

if(localStorage.getItem("dark")=="on"){

document.body.classList.add("bg-dark","text-white");

}

tombol.onclick=function(){

document.body.classList.toggle("bg-dark");

document.body.classList.toggle("text-white");

if(document.body.classList.contains("bg-dark")){

localStorage.setItem("dark","on");

}else{

localStorage.setItem("dark","off");

}

};

</script>

</body>
</html>