<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// 1. Ambil Tanggal Filter (Default: Hari Ini)
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-d');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

// Query SQL dengan alias yang jelas
$query = "SELECT 
            transaksi.id AS id_transaksi, 
            transaksi.waktu_transaksi AS waktu_bayar, 
            transaksi.total AS total_duit, 
            pelanggan.nama AS nama_pelanggan, 
            pembayaran.metode 
          FROM transaksi 
          INNER JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.id 
          INNER JOIN pembayaran ON transaksi.id = pembayaran.transaksi_id 
          ORDER BY transaksi.waktu_transaksi DESC";

$result = mysqli_query($koneksi, $query);
// Eksekusi query

// Tambahkan ini untuk cek apa errornya jika tetap gagal
if (!$result) {
    die("Pesan Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan | Tastegarden</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #ff007f; --dark: #1a1a2e; --bg: #fdf0f4; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); display: flex; margin: 0; }
        .sidebar { width: 260px; background: var(--dark); height: 100vh; position: fixed; padding: 30px 20px; color: white; }
        .sidebar h2 { color: #ffafcc; text-align: center; letter-spacing: 2px; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 12px; border-radius: 10px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: var(--primary); color: white; }
        
        .content { margin-left: 260px; width: 100%; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 25px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th { text-align: left; padding: 15px; color: #888; border-bottom: 2px solid #f0f0f0; }
        td { padding: 15px; border-bottom: 1px solid #f9f9f9; }
        
        .badge-metode { background: #ffe0ef; color: var(--primary); padding: 5px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: bold; }
        .filter-box { display: flex; gap: 15px; align-items: flex-end; margin-bottom: 20px; }
        input[type="date"] { padding: 10px; border-radius: 10px; border: 1px solid #ddd; }
        .btn-pink { background: var(--primary); color: white; border: none; padding: 12px 25px; border-radius: 12px; cursor: pointer; font-weight: 600; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>TASTEGARDEN</h2>
        <nav style="margin-top: 40px;">
            <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
            <a href="transaksi.php"><i class="fa fa-cash-register"></i> Transaksi</a>
            <a href="laporan.php" class="active"><i class="fa fa-file-invoice"></i> Laporan</a>
            <a href="logout.php" style="margin-top: 40px; color: #ff6b6b;"><i class="fa fa-power-off"></i> Keluar</a>
        </nav>
    </div>

    <div style="margin-bottom: 20px;" class="no-print">
    <button onclick="window.print()" class="btn-pink">
        <i class="fa fa-file-pdf"></i> Download PDF / Cetak Laporan
    </button>
</div>

<style>
    /* CSS supaya saat di-print sidebar tidak ikut muncul */
    @media print {
        .sidebar, .no-print, .filter-box { display: none !important; }
        .content { margin-left: 0 !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: none !important; }
    }
</style>

    <div class="content">
        <h1>Laporan Penjualan 📊</h1>
        <div class="card">
            <form action="" method="GET" class="filter-box">
                <div>
                    <label style="display:block; font-size:0.8rem;">Mulai</label>
                    <input type="date" name="tgl_awal" value="<?= $tgl_awal ?>">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem;">Sampai</label>
                    <input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>">
                </div>
                <button type="submit" class="btn-pink">Filter Laporan</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID TRX</th>
                        <th>Waktu Bayar</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_omzet = 0;
                    if(mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)): 
                            $total_omzet += $row['total_duit'];
                    ?>
                    <tr>
                        <td><strong>#<?= $row['id_transaksi'] ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['waktu_bayar'])) ?></td>
                        <td><?= $row['nama_pelanggan'] ? $row['nama_pelanggan'] : '<span style="color:#ccc">Umum</span>' ?></td>
                        <td><span class="badge-metode"><?= $row['metode'] ?></span></td>
                        <td style="color: var(--primary); font-weight: 600;">
                            Rp <?= number_format($row['total_duit'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 50px; color: #bbb;">Belum ada transaksi di periode ini.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="margin-top: 30px; padding-top: 20px; border-top: 2px dashed #eee;">
                <h2 style="margin:0;">Total Omzet: <span style="color: var(--primary);">Rp <?= number_format($total_omzet, 0, ',', '.') ?></span></h2>
            </div>
        </div>
    </div>
</body>
</html>