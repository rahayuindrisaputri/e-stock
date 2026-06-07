<?php
session_start();

include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];

    $password = md5($_POST['password']);

    $cek = mysqli_query($conn,"
    SELECT * FROM users
    WHERE username='$username'
    AND password='$password'
    ");

    if(mysqli_num_rows($cek) > 0){

        $_SESSION['login'] = true;

        header("Location: dashboard.php");

    }else{

        echo "
        <script>
        alert('Username atau Password Salah');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>PT Jayakurniawan Makmur Sentosa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Great+Vibes&display=swap" rel="stylesheet">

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

<h3 style="
color:#c40000;
font-family:'Cinzel', serif;
font-size:18px;
font-weight:bold;
text-shadow:2px 2px 3px rgba(255, 89, 89, 0.3);
">
PT Jayakurniawan Makmur Sentosa
</h3>

</div>

<form method="POST">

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
name="login"
class="btn btn-primary w-100">

Masuk

</button>

</form>

<p class="text-center mt-3">

Belum punya akun?

<a href="register.php">
Register
</a>

</p>

</div>
</div>
</div>
</div>

</body>
</html>