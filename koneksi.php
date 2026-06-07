<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "estock"
);

if(!$conn){

    die("Koneksi Database Gagal");

}

?>