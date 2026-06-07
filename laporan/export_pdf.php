<?php
include '../koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>

<title>Cetak Laporan Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

@media print{
    button, .no-print{
        display:none;
    }
}

</style>

</head>

<body>

<div class="container mt-4">

    <h2 class="text-center mb-4">
        LAPORAN DATA BARANG
    </h2>

    <!-- BUTTON -->
    <div class="no-print d-flex gap-2 mb-3">

        <a href="javascript:history.back()" class="btn btn-secondary">
            Kembali
        </a>

        <button onclick="window.print()" class="btn btn-primary">
            Print / Save PDF
        </button>

    </div>

    <table class="table table-bordered">

        <tr class="table-dark">
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Merk</th>
            <th>Stok</th>
            <th>Satuan</th>
        </tr>

        <?php
        $no=1;

        while($row=mysqli_fetch_assoc($data)){
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['kode_barang']; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['merk']; ?></td>
            <td><?= $row['stok']; ?></td>
            <td><?= $row['satuan']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

<script>
window.print();
</script>

</body>
</html>