<?php
// Memulai session untuk mengakses data session yang ada
session_start();

// Menghapus semua variabel session
$_SESSION = array();

// Menghancurkan session secara total
session_destroy();

// Mengarahkan user kembali ke halaman login setelah logout
header("Location: login.php");
exit;
?>