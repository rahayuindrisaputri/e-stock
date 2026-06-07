<?php
session_start();

include 'koneksi.php';

$data = mysqli_query($conn,"
SELECT * FROM users
LIMIT 1
");

$user = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama = $_POST['nama'];

$username = $_POST['username'];

$password = md5($_POST['password']);

mysqli_query($conn,"
UPDATE users SET

nama='$nama',
username='$username',
password='$password'

WHERE id_user='".$user['id_user']."'
");

echo "
<script>

alert('Profil berhasil diupdate');

window.location='dashboard.php';

</script>
";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Profil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow p-4">

<div class="text-center">

<img src="assets/img/logo.png"
width="120"
class="mb-3">

<h3 style="
color:#e53935;
font-family:'Cinzel', serif;
font-size:20px;
font-weight:bold;
">

EDIT PROFIL ADMIN

</h3>

</div>

<form method="POST">

<label>Nama Lengkap</label>

<input type="text"
name="nama"
value="<?= $user['nama']; ?>"
class="form-control mb-3"
required>

<label>Username</label>

<input type="text"
name="username"
value="<?= $user['username']; ?>"
class="form-control mb-3"
required>

<label>Password Baru</label>

<input type="password"
name="password"
class="form-control mb-4"
required>

<button type="submit"
name="update"
class="btn btn-primary">

Update Profil

</button>

<a href="dashboard.php"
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