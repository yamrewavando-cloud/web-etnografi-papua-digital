<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM budaya ORDER BY id_budaya DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Budaya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Data Budaya Papua</h2>

<hr>

<a href="dashboard.php" class="btn btn-secondary">
Dashboard
</a>

<a href="tambah.php" class="btn btn-success">
+ Tambah Budaya
</a>

<br><br>

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>No</th>

<th>Gambar</th>

<th>Nama</th>

<th>Kategori</th>

<th>Daerah</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td>

<img
src="../assets/img/<?= $row['gambar']; ?>"
width="100">

</td>

<td><?= $row['nama_budaya']; ?></td>

<td><?= $row['kategori']; ?></td>

<td><?= $row['daerah_asal']; ?></td>

<td>

<a
href="edit.php?id=<?= $row['id_budaya']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="hapus.php?id=<?= $row['id_budaya']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>

</html>