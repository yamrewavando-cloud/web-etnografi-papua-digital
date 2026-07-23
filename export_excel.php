<?php
include "../koneksi.php";

header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Budaya_Papua.xls");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Export Excel</title>
</head>

<body>

<h2>Data Budaya Papua</h2>

<table border="1">

<tr style="background:#198754;color:white;">

<th>No</th>
<th>Nama Budaya</th>
<th>Kategori</th>
<th>Daerah Asal</th>
<th>Deskripsi</th>

</tr>

<?php

$no=1;

$data=mysqli_query($conn,"SELECT * FROM budaya");

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nama_budaya']; ?></td>

<td><?= $d['kategori']; ?></td>

<td><?= $d['daerah_asal']; ?></td>

<td><?= $d['deskripsi']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>