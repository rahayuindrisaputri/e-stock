<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){

    $foto = $_FILES['foto']['name'];

    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file(
        $tmp,
        '../assets/upload/'.$foto
    );

    mysqli_query($conn,"
    INSERT INTO barang VALUES(
        '',
        '$_POST[kode_barang]',
        '$_POST[nama_barang]',
        '$_POST[merk]',
        '$_POST[stok]',
        '$_POST[satuan]',
        '$foto'
    )
    ");

    header("Location:data_barang.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="mb-4">
Tambah Barang
</h3>

<form method="POST"
enctype="multipart/form-data">

<label>Kode Barang</label>

<input type="text"
name="kode_barang"
class="form-control mb-3"
required>

<label>Nama Barang</label>

<input type="text"
name="nama_barang"
class="form-control mb-3"
required>

<label>Merk</label>

<input type="text"
name="merk"
class="form-control mb-3"
required>

<label>Stok</label>

<input type="number"
name="stok"
class="form-control mb-3"
required>

<label>Satuan</label>

<select name="satuan" class="form-control mb-3" required>
    <option value="pack" selected>pack</option>
    <option value="kg">kg</option>
    <option value="pcs">pcs</option>
</select>
<label>Foto Barang</label>

<input type="file"
name="foto"
class="form-control mb-4"
required>

<button class="btn btn-primary"
name="simpan">

Simpan

</button>

<a href="data_barang.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>
</div>

</body>
</html>