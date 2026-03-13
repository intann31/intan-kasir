<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM transaksi JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.id WHERE transaksi.id='$id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - Tastegarden</title>
    <style>
        body { font-family: 'Courier New', monospace; width: 300px; padding: 20px; border: 1px solid #eee; }
        .center { text-align: center; }
        hr { border-top: 1px dashed #000; }
        table { width: 100%; font-size: 12px; }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <h3>TASTEGARDEN POS</h3>
        <p>Nota: #TRX-<?= $id; ?><br><?= $data['tgl_transaksi']; ?></p>
    </div>
    <hr>
    <p>Pelanggan: <?= $data['nama']; ?></p>
    <hr>
    <table>
        <?php
        $detail = mysqli_query($koneksi, "SELECT * FROM transaksi_detail JOIN barang ON transaksi_detail.barang_id = barang.id WHERE transaksi_id='$id'");
        while($d = mysqli_fetch_assoc($detail)):
        ?>
        <tr>
            <td><?= $d['nama_barang']; ?> x<?= $d['qty']; ?></td>
            <td align="right">Rp<?= number_format($d['harga_satuan'] * $d['qty']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <hr>
    <p align="right">Total: Rp<?= number_format($data['total_harga']); ?></p>
    <p class="center">*** TERIMA KASIH ***</p>
</body>
</html>