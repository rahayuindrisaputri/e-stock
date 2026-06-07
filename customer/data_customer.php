<?php
include '../koneksi.php';

$cari = $_GET['cari'] ?? '';

$data = mysqli_query($conn,"
SELECT * FROM customer
WHERE nama_customer LIKE '%$cari%'
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Customer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<div class="d-flex justify-content-between mb-3">

<h3>Data Customer</h3>

<a href="tambah_customer.php"
class="btn btn-primary">
Tambah Customer
</a>

</div>

<form method="GET" class="mb-3">

<input type="text"
name="cari"
class="form-control"
placeholder="Cari customer...">

</form>

<table class="table table-bordered table-hover">

<tr class="table-primary">

<th>No</th>
<th>Nama Customer</th>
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

<td><?= $row['nama_customer']; ?></td>

<td><?= $row['alamat']; ?></td>

<td><?= $row['telepon']; ?></td>

<td>

<a href="edit_customer.php?id=<?= $row['id_customer']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_customer.php?id=<?= $row['id_customer']; ?>"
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