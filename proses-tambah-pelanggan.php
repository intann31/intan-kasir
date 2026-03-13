<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jk = $_POST['jenis_kelamin'];
    $telp = mysqli_real_escape_string($koneksi, $_POST['telp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // Pastikan nama tabel adalah 'pelanggan'
    $query = "INSERT INTO pelanggan (nama, jenis_kelamin, telp, alamat) 
              VALUES ('$nama', '$jk', '$telp', '$alamat')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pelanggan berhasil ditambahkan!'); window.location='pelanggan.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>