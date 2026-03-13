<?php
// 1. Aktifkan laporan error supaya kalau ada salah ketik langsung ketahuan
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// 2. Koneksi ke database (Pastikan nama database 'db_kasir' sudah benar)
$koneksi = mysqli_connect("127.0.0.1", "root", "", "db_kasir");

// Cek apakah koneksi ke database berhasil
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// 3. Proses saat tombol login diklik
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cari user di tabel 'users'
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        // Verifikasi password (teks biasa)
        if ($password == $data['password']) {
            // Jika berhasil, buat session
            $_SESSION['username'] = $data['username'];
            
            // Pindahkan ke dashboard
            header("Location: dashboard.php");
            exit; 
        } else {
            echo "<script>alert('Password salah!'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location='login.php';</script>";
    }
} else {
    // Jika file ini diakses langsung tanpa klik tombol login
    header("Location: login.php");
}
?>