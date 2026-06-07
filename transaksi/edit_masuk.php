<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM barang_masuk WHERE id_masuk='$id'
");
$row = mysqli_fetch_assoc($data);

$barang = mysqli_query($conn,"SELECT * FROM barang");
$supplier = mysqli_query($conn,"SELECT * FROM supplier");

if(isset($_POST['update'])){

    $tanggal = $_POST['tanggal'];
    $id_barang = $_POST['id_barang'];
    $id_supplier = $_POST['id_supplier'];
    $jumlah_baru = $_POST['jumlah'];

    // ambil data lama
    $old = mysqli_query($conn,"SELECT * FROM barang_masuk WHERE id_masuk='$id'");
    $lama = mysqli_fetch_assoc($old);

    $jumlah_lama = $lama['jumlah'];
    $barang_lama = $lama['id_barang'];

    // rollback stok lama
    mysqli_query($conn,"
        UPDATE barang
        SET stok = stok - '$jumlah_lama'
        WHERE id_barang='$barang_lama'
    ");

    // update data
    mysqli_query($conn,"
        UPDATE barang_masuk SET
        tanggal='$tanggal',
        id_barang='$id_barang',
        id_supplier='$id_supplier',
        jumlah='$jumlah_baru'
        WHERE id_masuk='$id'
    ");

    // tambah stok baru
    mysqli_query($conn,"
        UPDATE barang
        SET stok = stok + '$jumlah_baru'
        WHERE id_barang='$id_barang'
    ");

    echo "<script>
        alert('Data berhasil diupdate');
        window.location='barang_masuk.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<div class="card p-4 shadow">

<h3>Edit Barang Masuk</h3>

<form method="POST">

<label>Tanggal</label>
<input type="date" name="tanggal"
value="<?= $row['tanggal']; ?>"
class="form-control mb-2">

<label>Barang</label>
<select name="id_barang" class="form-control mb-2">
<?php while($b=mysqli_fetch_assoc($barang)){ ?>
<option value="<?= $b['id_barang']; ?>"
<?= ($b['id_barang']==$row['id_barang'])?'selected':'' ?>>
<?= $b['nama_barang']; ?>
</option>
<?php } ?>
</select>

<label>Supplier</label>
<select name="id_supplier" class="form-control mb-2">
<?php while($s=mysqli_fetch_assoc($supplier)){ ?>
<option value="<?= $s['id_supplier']; ?>"
<?= ($s['id_supplier']==$row['id_supplier'])?'selected':'' ?>>
<?= $s['nama_supplier']; ?>
</option>
<?php } ?>
</select>

<label>Jumlah</label>
<input type="number" name="jumlah"
value="<?= $row['jumlah']; ?>"
class="form-control mb-3">

<button name="update" class="btn btn-primary">
Update
</button>

<a href="barang_masuk.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

</body>
</html>