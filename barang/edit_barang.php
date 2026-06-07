<?php
session_start();

include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM barang
WHERE id_barang='$id'
");

$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$kode_barang = $_POST['kode_barang'];

$nama_barang = $_POST['nama_barang'];

$merk = $_POST['merk'];

$stok = $_POST['stok'];

$satuan = $_POST['satuan'];

$foto = $_FILES['foto']['name'];

$tmp = $_FILES['foto']['tmp_name'];

if($foto != ""){

move_uploaded_file(
$tmp,
"../assets/upload/".$foto
);

mysqli_query($conn,"
UPDATE barang SET

kode_barang='$kode_barang',
nama_barang='$nama_barang',
merk='$merk',
stok='$stok',
satuan='$satuan',
foto='$foto'

WHERE id_barang='$id'
");

}else{

mysqli_query($conn,"
UPDATE barang SET

kode_barang='$kode_barang',
nama_barang='$nama_barang',
merk='$merk',
stok='$stok',
satuan='$satuan'

WHERE id_barang='$id'
");

}

echo "
<script>

alert('Data barang berhasil diupdate');

window.location='data_barang.php';

</script>
";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow p-4">

<div class="text-center">

<img src="../assets/img/logo.png"
width="100"
class="mb-3">

<h3 style="
color:#e53935;
font-family:'Cinzel', serif;
font-size:22px;
font-weight:bold;
">

EDIT DATA BARANG

</h3>

</div>

<form method="POST"
enctype="multipart/form-data">

<label>Kode Barang</label>

<input type="text"
name="kode_barang"
value="<?= $d['kode_barang']; ?>"
class="form-control mb-3"
required>

<label>Nama Barang</label>

<input type="text"
name="nama_barang"
value="<?= $d['nama_barang']; ?>"
class="form-control mb-3"
required>

<label>Merk</label>

<input type="text"
name="merk"
value="<?= $d['merk']; ?>"
class="form-control mb-3"
required>

<label>Stok</label>

<input type="number"
name="stok"
value="<?= $d['stok']; ?>"
class="form-control mb-3"
required>

<label>Satuan</label>

<input type="text"
name="satuan"
value="<?= $d['satuan']; ?>"
class="form-control mb-3"
required>

<label>Foto Lama</label><br>

<img src="../assets/upload/<?= $d['foto']; ?>"
width="120"
class="mb-3 rounded shadow">

<label>Upload Foto Baru</label>

<input type="file"
name="foto"
class="form-control mb-4">

<button type="submit"
name="update"
class="btn btn-primary">

Update Barang

</button>

<a href="data_barang.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>
</div>
</div>
</div>

</body>
</html>