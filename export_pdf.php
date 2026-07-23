<?php
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Data Budaya Papua</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:40px;
    font-family:Arial, Helvetica, sans-serif;
}

h2{
    text-align:center;
    margin-bottom:10px;
}

p{
    text-align:center;
}

table{
    width:100%;
}

@media print{

button{
display:none;
}

}

</style>

</head>
<body>

<button onclick="window.print()" class="btn btn-danger mb-4">
🖨 Cetak / Simpan PDF
</button>

<h2>LAPORAN DATA BUDAYA PAPUA</h2>

<p>
Website Informasi Etnografi Papua Digital
</p>

<table class="table table-bordered table-striped">

<thead class="table-success">

<tr>

<th>No</th>

<th>Nama Budaya</th>

<th>Kategori</th>

<th>Daerah Asal</th>

<th>Deskripsi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$query=mysqli_query($conn,"SELECT * FROM budaya");

while($data=mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $data['nama_budaya']; ?></td>

<td><?= $data['kategori']; ?></td>

<td><?= $data['daerah_asal']; ?></td>

<td><?= $data['deskripsi']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<br>

<p style="text-align:right">

Dicetak pada :
<?= date("d-m-Y H:i"); ?>

</p>

</body>
</html>