<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM customer
WHERE id_customer='$id'
");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    mysqli_query($conn,"
    UPDATE customer SET

    nama_customer='$_POST[nama_customer]',
    alamat='$_POST[alamat]',
    telepon='$_POST[telepon]'

    WHERE id_customer='$id'
    ");

    header("Location:data_customer.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Customer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="mb-4">
Edit Customer
</h3>

<form method="POST">

<label>Nama Customer</label>

<input type="text"
name="nama_customer"
value="<?= $row['nama_customer']; ?>"
class="form-control mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control mb-3"><?= $row['alamat']; ?></textarea>

<label>Telepon</label>

<input type="text"
name="telepon"
value="<?= $row['telepon']; ?>"
class="form-control mb-4">

<button class="btn btn-success"
name="update">

Update

</button>

<a href="data_customer.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>
</div>

</body>
</html>