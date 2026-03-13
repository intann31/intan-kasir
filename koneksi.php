<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kasir"; // Sesuai dengan nama database di screenshot kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>