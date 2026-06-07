<?php
include '../koneksi.php';

$cari = $_GET['cari'] ?? '';

$data = mysqli_query($conn,"
SELECT * FROM barang
WHERE nama_barang LIKE '%$cari%'
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<div class="d-flex justify-content-between mb-3">

<h3>Data Barang</h3>

<a href="tambah_barang.php"
class="btn btn-primary">
Tambah Barang
</a>

</div>

<form method="GET" class="mb-3">

<input type="text"
name="cari"
class="form-control"
placeholder="Cari barang...">

</form>

<table class="table table-bordered table-hover">

<tr class="table-primary">

<th>No</th>
<th>Foto</th>
<th>Kode</th>
<th>Nama Barang</th>
<th>Merk</th>
<th>Stok</th>
<th>Satuan</th>
<th>Aksi</th>

</tr>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td>

<img src="../assets/upload/<?= $row['foto']; ?>"
width="70">

</td>

<td><?= $row['kode_barang']; ?></td>

<td><?= $row['nama_barang']; ?></td>

<td><?= $row['merk']; ?></td>

<td><?= $row['stok']; ?></td>

<td><?= $row['satuan']; ?></td>

<td>

<a href="edit_barang.php?id=<?= $row['id_barang']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_barang.php?id=<?= $row['id_barang']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="../dashboard.php"
class="btn btn-secondary">
Kembali
</a>

</div>
</div>

</body>
</html>