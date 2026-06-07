<?php
include '../koneksi.php';


// =====================
// HAPUS DATA
// =====================
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM barang_keluar WHERE id_keluar='$id'");

    echo "<script>
        alert('Data berhasil dihapus');
        window.location='barang_keluar.php';
    </script>";
}


// =====================
// AMBIL DATA
// =====================
$data = mysqli_query($conn,"
SELECT * FROM barang_keluar
JOIN barang ON barang_keluar.id_barang=barang.id_barang
JOIN customer ON barang_keluar.id_customer=customer.id_customer
ORDER BY id_keluar DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Barang Keluar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between mb-3">

        <h3>Barang Keluar</h3>

        <div class="d-flex gap-2">
            <a href="../dashboard.php" class="btn btn-secondary">Kembali</a>
            <a href="tambah_keluar.php" class="btn btn-primary">Tambah</a>
        </div>

    </div>

    <!-- TABLE -->
    <table class="table table-bordered table-striped">

        <tr class="table-dark">
            <th>No</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Customer</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no=1;
        while($row=mysqli_fetch_assoc($data)){
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['nama_customer']; ?></td>

            <!-- AKSI -->
            <td>

                <!-- EDIT -->
                <a href="edit_keluar.php?id=<?= $row['id_keluar']; ?>"
                   class="btn btn-warning btn-sm">
                   Edit
                </a>

                <!-- HAPUS -->
                <a href="barang_keluar.php?hapus=<?= $row['id_keluar']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin mau hapus data ini?')">
                   Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>
</div>

</body>
</html>