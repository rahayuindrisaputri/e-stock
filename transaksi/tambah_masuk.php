<?php
include '../koneksi.php';

$barang = mysqli_query($conn,"SELECT * FROM barang");
$supplier = mysqli_query($conn,"SELECT * FROM supplier");

if(isset($_POST['simpan'])){

mysqli_query($conn,"
INSERT INTO barang_masuk VALUES(
'',
'$_POST[tanggal]',
'$_POST[id_barang]',
'$_POST[jumlah]',
'$_POST[id_supplier]'
)
");

mysqli_query($conn,"
UPDATE barang SET
stok = stok + $_POST[jumlah]
WHERE id_barang='$_POST[id_barang]'
");

header("Location:barang_masuk.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Barang Masuk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="mb-4">
Tambah Barang Masuk
</h3>

<form method="POST">

<label>Tanggal</label>

<input type="date"
name="tanggal"
class="form-control mb-3">

<label>Barang</label>

<select name="id_barang"
class="form-control mb-3">

<?php while($b=mysqli_fetch_assoc($barang)){ ?>

<option value="<?= $b['id_barang']; ?>">

<?= $b['nama_barang']; ?>

</option>

<?php } ?>

</select>

<label>Jumlah</label>

<input type="number"
name="jumlah"
class="form-control mb-3">

<label>Supplier</label>

<select name="id_supplier"
class="form-control mb-4">

<?php while($s=mysqli_fetch_assoc($supplier)){ ?>

<option value="<?= $s['id_supplier']; ?>">

<?= $s['nama_supplier']; ?>

</option>

<?php } ?>

</select>

<button class="btn btn-primary"
name="simpan">

Simpan

</button>

</form>

</div>
</div>

</body>
</html>