<?php
include 'koneksi.php';

// Ambil data dari form
$id     = $_POST['id'];
$nama   = $_POST['nama'];
$telp   = $_POST['telp']; 
$alamat = $_POST['alamat'];

// Query UPDATE yang sudah disesuaikan dengan nama kolom database kamu
// Ganti 'telepon' menjadi 'telp' sesuai database kamu
$query = "UPDATE pelanggan SET nama='$nama', telp='$telp', alamat='$alamat' WHERE id='$id'";
$update = mysqli_query($koneksi, $query);

if ($update) {
    echo "<script>alert('Data Berhasil Diupdate!'); window.location='pelanggan.php';</script>";
} else {
    echo "Gagal Update: " . mysqli_error($koneksi);
}
?>