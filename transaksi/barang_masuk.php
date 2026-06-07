<?php
include '../koneksi.php';


// =====================
// HAPUS BARANG MASUK
// =====================
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    // ambil data lama
    $old = mysqli_query($conn,"
        SELECT * FROM barang_masuk WHERE id_masuk='$id'
    ");
    $data = mysqli_fetch_assoc($old);

    $id_barang = $data['id_barang'];
    $jumlah = $data['jumlah'];

    // hapus data
    mysqli_query($conn,"
        DELETE FROM barang_masuk WHERE id_masuk='$id'
    ");

    // rollback stok
    mysqli_query($conn,"
        UPDATE barang
        SET stok = stok - '$jumlah'
        WHERE id_barang='$id_barang'
    ");

    echo "<script>
        alert('Data berhasil dihapus');
        window.location='barang_masuk.php';
    </script>";
}


// =====================
// DATA DROPDOWN
// =====================
$data_barang = mysqli_query($conn,"SELECT * FROM barang");
$data_supplier = mysqli_query($conn,"SELECT * FROM supplier");


// =====================
// SIMPAN DATA
// =====================
if(isset($_POST['simpan'])){

    $tanggal = $_POST['tanggal'];
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $id_supplier = $_POST['id_supplier'];

    mysqli_query($conn,"
        INSERT INTO barang_masuk (tanggal, id_barang, jumlah, id_supplier)
        VALUES ('$tanggal', '$id_barang', '$jumlah', '$id_supplier')
    ");

    // update stok
    mysqli_query($conn,"
        UPDATE barang
        SET stok = stok + '$jumlah'
        WHERE id_barang='$id_barang'
    ");

    echo "<script>
        alert('Barang masuk berhasil ditambahkan');
        window.location='barang_masuk.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Barang Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

    <div class="d-flex justify-content-between mb-3">

        <h3>Barang Masuk</h3>

    </div>

    <!-- FORM -->
    <form method="POST">

        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-2" required>

        <label>Barang</label>
        <select name="id_barang" class="form-control mb-2" required>
            <option value="">-- Pilih Barang --</option>
            <?php while($b=mysqli_fetch_assoc($data_barang)){ ?>
                <option value="<?= $b['id_barang']; ?>">
                    <?= $b['nama_barang']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Jumlah</label>
        <input type="number" name="jumlah" class="form-control mb-2" required>

        <label>Supplier</label>
        <select name="id_supplier" class="form-control mb-3" required>
            <option value="">-- Pilih Supplier --</option>
            <?php while($s=mysqli_fetch_assoc($data_supplier)){ ?>
                <option value="<?= $s['id_supplier']; ?>">
                    <?= $s['nama_supplier']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="simpan" class="btn btn-primary">
            Simpan
        </button>

        <a href="../dashboard.php" class="btn btn-secondary">
            Kembali
        </a>

    </form>

    <hr>

    <!-- TABEL -->
    <h4>Riwayat Barang Masuk</h4>

    <table class="table table-bordered table-striped">

        <tr class="table-dark">
            <th>No</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Supplier</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($conn,"
            SELECT * FROM barang_masuk
            JOIN barang ON barang_masuk.id_barang=barang.id_barang
            JOIN supplier ON barang_masuk.id_supplier=supplier.id_supplier
            ORDER BY id_masuk DESC
        ");

        while($row=mysqli_fetch_assoc($query)){
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['nama_supplier']; ?></td>

            <td>
                <a href="edit_masuk.php?id=<?= $row['id_masuk']; ?>"
                   class="btn btn-warning btn-sm">
                   Edit
                </a>

                <a href="barang_masuk.php?hapus=<?= $row['id_masuk']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus data ini?')">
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