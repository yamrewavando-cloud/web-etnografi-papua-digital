<?php
session_start();
include "../koneksi.php";

// ===========================
// CEK LOGIN
// ===========================
if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

// ===========================
// AMBIL ID
// ===========================
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];

// ===========================
// AMBIL DATA
// ===========================
$data = mysqli_query($conn,"SELECT * FROM budaya WHERE id_budaya='$id'");

if(mysqli_num_rows($data)==0){
    echo "<script>
    alert('Data tidak ditemukan');
    window.location='dashboard.php';
    </script>";
    exit;
}

$d = mysqli_fetch_assoc($data);

// ===========================
// PROSES UPDATE
// ===========================
if(isset($_POST['update'])){

    $nama = mysqli_real_escape_string($conn,$_POST['nama_budaya']);
    $kategori = mysqli_real_escape_string($conn,$_POST['kategori']);
    $daerah = mysqli_real_escape_string($conn,$_POST['daerah_asal']);
    $deskripsi = mysqli_real_escape_string($conn,$_POST['deskripsi']);

    $gambar = $d['gambar'];

    if($_FILES['gambar']['name']!=""){

        $namaFile = time()."_".basename($_FILES['gambar']['name']);

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../assets/img/".$namaFile
        );

        $gambar = $namaFile;
    }

    mysqli_query($conn,"
    UPDATE budaya SET

    nama_budaya='$nama',
    kategori='$kategori',
    daerah_asal='$daerah',
    deskripsi='$deskripsi',
    gambar='$gambar'

    WHERE id_budaya='$id'
    ");

    echo "<script>

    alert('Data berhasil diupdate');

    window.location='dashboard.php';

    </script>";

    exit;

}
?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Edit Budaya</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
rel="stylesheet">
<style>

body{
    background:#eef3f8;
    font-family:'Segoe UI',sans-serif;
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.card-header{
    background:#198754;
    color:white;
}

.btn{
    border-radius:30px;
}

#preview{
    width:100%;
    max-height:300px;
    object-fit:cover;
    border-radius:15px;
    margin-top:15px;
    border:3px solid #198754;
}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

<div class="row justify-content-center">

<div class="col-lg-9">

<div class="card">

<div class="card-header">

<h3>

<i class="bi bi-pencil-square"></i>

Edit Data Budaya Papua

</h3>

</div>

<div class="card-body">

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Budaya</label>

<input
type="text"
name="nama_budaya"
class="form-control"
value="<?= $d['nama_budaya']; ?>"
required>

</div>

<div class="mb-3">

<label>Kategori</label>

<select
name="kategori"
class="form-select"
required>

<?php

$kategori=[
"Rumah Adat",
"Tarian",
"Senjata Tradisional",
"Pakaian Adat",
"Alat Musik",
"Makanan Tradisional",
"Upacara Adat",
"Lagu Daerah",
"Kerajinan"
];

foreach($kategori as $k){

?>

<option
value="<?= $k ?>"
<?= ($d['kategori']==$k) ? "selected" : ""; ?>>

<?= $k ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Daerah Asal</label>

<input
type="text"
name="daerah_asal"
class="form-control"
value="<?= $d['daerah_asal']; ?>"
required>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
rows="6"
class="form-control"
required><?= $d['deskripsi']; ?></textarea>

</div>

<div class="mb-3">

<label>Gambar Saat Ini</label>

<br>

<?php if($d['gambar']!=""){ ?>

<img

src="../assets/img/<?= $d['gambar']; ?>"

id="preview"

>

<?php }else{ ?>

<p class="text-secondary">

Belum ada gambar.

</p>

<img id="preview" style="display:none;">

<?php } ?>

</div>

<div class="mb-3">

<label>Ganti Gambar</label>

<input
type="file"
name="gambar"
id="gambar"
class="form-control"
accept=".jpg,.jpeg,.png,.webp">

</div>

<div class="d-flex justify-content-between">

<a
href="dashboard.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

<button
type="submit"
name="update"
class="btn btn-success">

<i class="bi bi-save"></i>

Update Data

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ===========================
// PREVIEW GAMBAR BARU
// ===========================

const gambar = document.getElementById("gambar");
const preview = document.getElementById("preview");

gambar.addEventListener("change", function(){

    let file = this.files[0];

    if(!file){
        return;
    }

    // ===========================
    // VALIDASI FORMAT
    // ===========================

    let ext = file.name.split('.').pop().toLowerCase();

    let allow = ["jpg","jpeg","png","webp"];

    if(!allow.includes(ext)){

        alert("Format gambar harus JPG, JPEG, PNG atau WEBP.");

        this.value="";

        return;

    }

    // ===========================
    // VALIDASI UKURAN
    // ===========================

    if(file.size > 2*1024*1024){

        alert("Ukuran gambar maksimal 2 MB.");

        this.value="";

        return;

    }

    // ===========================
    // PREVIEW
    // ===========================

    let reader = new FileReader();

    reader.onload = function(e){

        preview.src = e.target.result;

        preview.style.display = "block";

    }

    reader.readAsDataURL(file);

});

</script>

</body>

</html>