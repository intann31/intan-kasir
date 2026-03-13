<?php
include 'koneksi.php';

// Ambil ID dari URL (Contoh: id=23)
$id_trx = $_GET['id'];

// Query sakti untuk mengambil semua data sekaligus (Transaksi + Nama Pelanggan + Metode)
$query = mysqli_query($koneksi, "SELECT transaksi.*, pelanggan.nama AS nama_pelanggan, pembayaran.metode 
          FROM transaksi 
          JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.id 
          LEFT JOIN pembayaran ON transaksi.id = pembayaran.transaksi_id
          WHERE transaksi.id = '$id_trx'");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk #<?= $id_trx; ?></title>
    <style>
        body { font-family: monospace; width: 300px; margin: auto; }
        .text-center { text-align: center; }
        .pink { color: #ff007f; font-weight: bold; }
    </style>
</head>
<body>
    <div class="text-center">
        <h2 class="pink">TASTEGARDEN</h2>
        <p>Jl. Jatinangor No. 123, Sumedang</p>
    </div>
    <hr>
    <p>ID TRX : #<?= $data['id']; ?></p>
    <p>Tgl &nbsp;&nbsp; : <?= date('d/m/Y H:i', strtotime($data['waktu_transaksi'])); ?></p>
    
    <p>Cust &nbsp; : <?= $data['nama_pelanggan']; ?></p>
    <hr>
    
    <table width="100%">
        <tr>
            <td><strong>TOTAL</strong></td>
            <td align="right"><strong>Rp <?= number_format($data['total'], 0, ',', '.'); ?></strong></td>
        </tr>
    </table>
    
    <p>Metode : <?= $data['metode'] ? $data['metode'] : 'Cash'; ?></p>
    
    <hr>
    <div class="text-center">
        <p>~~ Terima Kasih ~~</p>
        <p>Kritik & Saran: @tastegarden.id</p>
    </div>

    <script>window.print();</script>
</body>
</html>