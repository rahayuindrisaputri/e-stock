<?php
include '../koneksi.php';

$id = $_GET['id'];

// ambil data lama
$data_edit = mysqli_query($conn,"
SELECT * FROM barang_keluar WHERE id_keluar='$id'
");
$row = mysqli_fetch_assoc($data_edit);

// data dropdown
$barang = mysqli_query($conn,"SELECT * FROM barang");
$customer = mysqli_query($conn,"SELECT * FROM customer");


// ======================
// PROSES UPDATE
// ======================
if(isset($_POST['update'])){

    $tanggal = $_POST['tanggal'];
    $id_barang = $_POST['id_barang'];
    $id_customer = $_POST['id_customer'];
    $jumlah_baru = $_POST['jumlah'];

    // ambil data lama untuk rollback stok
    $old = mysqli_query($conn,"SELECT * FROM barang_keluar WHERE id_keluar='$id'");
    $old_data = mysqli_fetch_assoc($old);

    $jumlah_lama = $old_data['jumlah'];
    $barang_lama = $old_data['id_barang'];

    // rollback stok lama
    mysqli_query($conn,"
        UPDATE barang
        SET stok = stok + '$jumlah_lama'
        WHERE id_barang='$barang_lama'
    ");

    // update data transaksi
    mysqli_query($conn,"
        UPDATE barang_keluar SET
        tanggal='$tanggal',
        id_barang='$id_barang',
        id_customer='$id_customer',
        jumlah='$jumlah_baru'
        WHERE id_keluar='$id'
    ");

    // kurangi stok baru
    mysqli_query($conn,"
        UPDATE barang
        SET stok = stok - '$jumlah_baru'
        WHERE id_barang='$id_barang'
    ");

    echo "<script>
        alert('Data berhasil diupdate');
        window.location='barang_keluar.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

    <h3 class="mb-4">Edit Barang Keluar</h3>

    <form method="POST">

        <!-- TANGGAL -->
        <label>Tanggal</label>
        <input type="date" name="tanggal"
               value="<?= $row['tanggal']; ?>"
               class="form-control mb-3" required>

        <!-- BARANG -->
        <label>Barang</label>
        <select name="id_barang" class="form-control mb-3" required>
            <?php while($b = mysqli_fetch_assoc($barang)){ ?>
                <option value="<?= $b['id_barang']; ?>"
                    <?= ($b['id_barang'] == $row['id_barang']) ? 'selected' : '' ?>>
                    <?= $b['nama_barang']; ?>
                </option>
            <?php } ?>
        </select>

        <!-- CUSTOMER -->
        <label>Customer</label>
        <select name="id_customer" class="form-control mb-3" required>
            <?php while($c = mysqli_fetch_assoc($customer)){ ?>
                <option value="<?= $c['id_customer']; ?>"
                    <?= ($c['id_customer'] == $row['id_customer']) ? 'selected' : '' ?>>
                    <?= $c['nama_customer']; ?>
                </option>
            <?php } ?>
        </select>

        <!-- JUMLAH -->
        <label>Jumlah</label>
        <input type="number" name="jumlah"
               value="<?= $row['jumlah']; ?>"
               class="form-control mb-3" required>

        <!-- BUTTON -->
        <button type="submit" name="update" class="btn btn-primary">
            Update
        </button>

        <a href="barang_keluar.php" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</div>

</body>
</html>