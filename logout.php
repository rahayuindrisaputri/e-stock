<?php
include 'koneksi.php';

if(isset($_POST['register'])){

    $nama = $_POST['nama'];

    $username = $_POST['username'];

    $password = md5($_POST['password']);

    $cek = mysqli_query($conn,"
    SELECT * FROM users
    WHERE username='$username'
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
        alert('Username sudah digunakan');
        </script>
        ";

    }else{

        mysqli_query($conn,"
        INSERT INTO users VALUES(
            '',
            '$nama',
            '$username',
            '$password',
            'admin'
        )
        ");

        echo "
        <script>
        alert('Register Berhasil');

        window.location='login.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register E-STOCK</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow p-4 login-box">

<div class="text-center">

<img src="assets/img/logo.png"
width="100"
class="mb-3">

<h3 class="mb-4">
REGISTER E-STOCK
</h3>

</div>

<form method="POST">

<label>Nama Lengkap</label>

<input type="text"
name="nama"
class="form-control mb-3"
required>

<label>Username</label>

<input type="text"
name="username"
class="form-control mb-3"
required>

<label>Password</label>

<input type="password"
name="password"
class="form-control mb-4"
required>

<button type="submit"
name="register"
class="btn btn-success w-100">

Daftar

</button>

</form>

<p class="text-center mt-3">

Sudah punya akun?

<a href="login.php">
Login
</a>

</p>

</div>
</div>
</div>
</div>

</body>
</html>