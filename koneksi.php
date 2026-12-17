<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "tutorial";

$connect = mysqli_connect($host, $user, $password, $database);

if (!$connect) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($connect, "utf8mb4");
