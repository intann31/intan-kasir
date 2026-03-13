<?php
include 'koneksi.php';

// Pastikan nama di dalam $_POST[] sama dengan atribut 'name' di form transaksi.php
$id_pel = $_POST['id_pelanggan']; 
$total  = $_POST['total_harga']; 
$waktu  = date('Y-m-d H:i:s');

// 1. Simpan ke tabel transaksi
$q_trx = "INSERT INTO transaksi (waktu_transaksi, total, pelanggan_id) VALUES ('$waktu', '$total', '$id_pel')";
mysqli_query($koneksi, $q_trx);

// Ambil ID transaksi barusan
$id_baru = mysqli_insert_id($koneksi);

// 2. Simpan ke tabel pembayaran (Supaya metode tidak kosong dan total tidak Rp 0)
$q_byr = "INSERT INTO pembayaran (waktu_bayar, total, metode, transaksi_id) VALUES ('$waktu', '$total', 'Cash', '$id_baru')";
$simpan = mysqli_query($koneksi, $q_byr);

if ($simpan) {
    header("Location: cetak-struk.php?id=$id_baru");
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>