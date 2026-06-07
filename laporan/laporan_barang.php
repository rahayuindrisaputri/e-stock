<?php
include '../koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

    <h3 class="mb-4">
        Laporan Barang
    </h3>

    <!-- BUTTON -->
    <div class="d-flex gap-2 mb-3">

        <a href="../dashboard.php" class="btn btn-secondary">
            Kembali
        </a>

        <a href="export_pdf.php" class="btn btn-danger">
            Export PDF
        </a>

    </div>

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Merk</th>
            <th>Stok</th>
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

        </tr>

        <?php } ?>

    </table>

</div>

</div>

</body>
</html>