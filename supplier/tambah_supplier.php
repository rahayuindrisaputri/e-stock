<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){

mysqli_query($conn,"
INSERT INTO supplier VALUES(
'',
'$_POST[nama_supplier]',
'$_POST[alamat]',
'$_POST[telepon]'
)
");

header("Location:data_supplier.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Supplier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="mb-4">
Tambah Supplier
</h3>

<form method="POST">

<label>Nama Supplier</label>

<input type="text"
name="nama_supplier"
class="form-control mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control mb-3"></textarea>

<label>Telepon</label>

<input type="text"
name="telepon"
class="form-control mb-4">

<button class="btn btn-primary"
name="simpan">

Simpan

</button>

<a href="data_supplier.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>
</div>

</body>
</html>