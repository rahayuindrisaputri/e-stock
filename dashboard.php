<?php
session_start();

include 'koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location: login.php");
}

$jml_barang = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM barang")
);

$jml_supplier = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM supplier")
);

$jml_customer = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM customer")
);

$jml_masuk = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM barang_masuk")
);

$jml_keluar = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM barang_keluar")
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard E-STOCK</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Great+Vibes&display=swap" rel="stylesheet">

</head>

<body>

<div class="sidebar">

<div class="text-center mb-4">

<img src="assets/img/logo.png"
width="100"
class="mb-2">

<h3 style="
color: #eb0400;
font-family:'Cinzel', serif;
font-size:18px;
font-weight:bold;
text-shadow:2px 2px 3px rgba(185, 174, 174, 0.7);
">
PT JAYAKURNIAWAN MAKMUR SENTOSA
</h3>

<p class="sub-pt">
Industrial Chemical And Cleansers for Industry
</p>

</div>

<a href="dashboard.php" class="menu">
Dashboard
</a>

<a href="barang/data_barang.php" class="menu">
Data Barang
</a>

<a href="supplier/data_supplier.php" class="menu">
Supplier
</a>

<a href="customer/data_customer.php" class="menu">
Customer
</a>

<a href="transaksi/barang_masuk.php" class="menu">
Barang Masuk
</a>

<a href="transaksi/barang_keluar.php" class="menu">
Barang Keluar
</a>

<a href="laporan/laporan_barang.php" class="menu">
Laporan
</a>

<a href="profil.php" class="menu">
Edit Profil
</a>

<a href="logout.php" class="menu">
Logout
</a>

</div>

<div class="content">

<h2 class="mb-4">
Dashboard
</h2>

<div class="row">

<div class="col-md-3">

<div class="card-box bg-primary">

<h2><?= $jml_barang; ?></h2>

<p>Total Barang</p>

</div>
</div>

<div class="col-md-3">

<div class="card-box bg-success">

<h2><?= $jml_supplier; ?></h2>

<p>Total Supplier</p>

</div>
</div>

<div class="col-md-3">

<div class="card-box bg-warning">

<h2><?= $jml_customer; ?></h2>

<p>Total Customer</p>

</div>
</div>

<div class="col-md-3">

<div class="card-box bg-danger">

<h2><?= $jml_masuk; ?></h2>

<p>Barang Masuk</p>

</div>
</div>

</div>

<div class="card shadow p-4 mt-4">

<h4 class="mb-4">
Grafik Stok Barang
</h4>

<canvas id="grafik"></canvas>

</div>

</div>

<script>

const ctx = document.getElementById('grafik');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Barang',
            'Supplier',
            'Customer',
            'Masuk',
            'Keluar'
        ],

        datasets: [{

            label: 'Data Sistem',

            data: [
                <?= $jml_barang; ?>,
                <?= $jml_supplier; ?>,
                <?= $jml_customer; ?>,
                <?= $jml_masuk; ?>,
                <?= $jml_keluar; ?>
            ],

            borderWidth: 1

        }]
    },

    options: {

        responsive:true,

        scales: {

            y: {

                beginAtZero:true

            }
        }
    }
});

</script>

</body>
</html>