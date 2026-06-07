<?php
include '../koneksi.php';

$cari = $_GET['cari'] ?? '';

$data = mysqli_query($conn,"
SELECT * FROM supplier
WHERE nama_supplier LIKE '%$cari%'
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Supplier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<div class="d-flex justify-content-between mb-3">

<h3>Data Supplier</h3>

<a href="tambah_supplier.php"
class="btn btn-primary">
Tambah Supplier
</a>

</div>

<form method="GET" class="mb-3">

<input type="text"
name="cari"
class="form-control"
placeholder="Cari supplier...">

</form>

<table class="table table-bordered table-hover">

<tr class="table-primary">

<th>No</th>
<th>Nama Supplier</th>
<th>Alamat</th>
<th>Telepon</th>
<th>Aksi</th>

</tr>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama_supplier']; ?></td>

<td><?= $row['alamat']; ?></td>

<td><?= $row['telepon']; ?></td>

<td>

<a href="edit_supplier.php?id=<?= $row['id_supplier']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_supplier.php?id=<?= $row['id_supplier']; ?>"
class="btn btn-danger btn-sm">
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