<?php
session_start();
include "../koneksi.php";

// Cek Login
if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

// Proses Simpan
if(isset($_POST['simpan'])){

    $nama       = mysqli_real_escape_string($conn,$_POST['nama_budaya']);
    $kategori   = mysqli_real_escape_string($conn,$_POST['kategori']);
    $daerah     = mysqli_real_escape_string($conn,$_POST['daerah_asal']);
    $deskripsi  = mysqli_real_escape_string($conn,$_POST['deskripsi']);

    $gambar = "";

    if($_FILES['gambar']['name']!=""){

        $namaFile = time()."_".basename($_FILES['gambar']['name']);

        $tujuan = "../assets/img/".$namaFile;

        move_uploaded_file($_FILES['gambar']['tmp_name'],$tujuan);

        $gambar = $namaFile;
    }

    $simpan = mysqli_query($conn,"
    INSERT INTO budaya
    (
        nama_budaya,
        kategori,
        daerah_asal,
        deskripsi,
        gambar,
        created_at
    )
    VALUES
    (
        '$nama',
        '$kategori',
        '$daerah',
        '$deskripsi',
        '$gambar',
        NOW()
    )
    ");

    if($simpan){

        echo "<script>
        alert('Data berhasil ditambahkan');
        window.location='dashboard.php';
        </script>";

        exit;

    }else{

        echo "<script>
        alert('Gagal menyimpan data');
        </script>";

    }

}
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Budaya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
    border-radius:18px 18px 0 0 !important;
}

.btn{
    border-radius:30px;
}

#preview{
    width:100%;
    max-height:300px;
    object-fit:cover;
    border-radius:15px;
    display:none;
    margin-top:15px;
    border:3px solid #198754;
}

textarea{
    resize:none;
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

<i class="bi bi-plus-circle"></i>

Tambah Data Budaya Papua

</h3>

</div>

<div class="card-body">

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">

Nama Budaya

</label>

<input
type="text"
name="nama_budaya"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Kategori

</label>

<select
name="kategori"
class="form-select"
required>

<option value="">-- Pilih Kategori --</option>

<option>Rumah Adat</option>

<option>Tarian</option>

<option>Senjata Tradisional</option>

<option>Pakaian Adat</option>

<option>Alat Musik</option>

<option>Makanan Tradisional</option>

<option>Upacara Adat</option>

<option>Lagu Daerah</option>

<option>Kerajinan</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Daerah Asal

</label>

<input
type="text"
name="daerah_asal"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Deskripsi

</label>

<textarea
name="deskripsi"
rows="6"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Upload Gambar

</label>

<input
type="file"
name="gambar"
id="gambar"
class="form-control"
accept="image/*">

<img id="preview">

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
name="simpan"
class="btn btn-success">

<i class="bi bi-save"></i>

Simpan Data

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

// ==========================
// PREVIEW GAMBAR
// ==========================

const gambar=document.getElementById("gambar");

const preview=document.getElementById("preview");

gambar.addEventListener("change",function(){

let file=this.files[0];

if(!file){

preview.style.display="none";

return;

}

// ==========================
// VALIDASI FORMAT
// ==========================

let ext=file.name.split('.').pop().toLowerCase();

let allow=['jpg','jpeg','png','webp'];

if(!allow.includes(ext)){

alert("Format gambar harus JPG, JPEG, PNG atau WEBP");

this.value="";

preview.style.display="none";

return;

}

// ==========================
// VALIDASI UKURAN
// ==========================

if(file.size>2*1024*1024){

alert("Ukuran gambar maksimal 2 MB");

this.value="";

preview.style.display="none";

return;

}

// ==========================
// PREVIEW
// ==========================

let reader=new FileReader();

reader.onload=function(e){

preview.src=e.target.result;

preview.style.display="block";

}

reader.readAsDataURL(file);

});

</script>

</body>

</html>