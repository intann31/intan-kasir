<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }
$koneksi = mysqli_connect("localhost", "root", "", "db_kasir");

// Proses Tambah Menu (Tanpa Logika Foto)
if (isset($_POST['tambah'])) {
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    // Query langsung simpan data tanpa kolom foto
    mysqli_query($koneksi, "INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES ('$kode', '$nama', '$harga', '$stok')");
    
    header("Location: menu-restoran.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Restoran - Tastegarden</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Noto+Sans+KR:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --neon-pink: #ff007f; --pastel-pink: #ffafcc; --dark-korea: #1a1a2e; --glass: rgba(255, 255, 255, 0.8); }
        body { font-family: 'Poppins', sans-serif; background: #fdf0f4; margin: 0; display: flex; }
        .sidebar { width: 280px; height: 100vh; background: var(--dark-korea); color: white; position: fixed; padding: 30px 20px; border-radius: 0 30px 30px 0; }
        .sidebar h2 { font-family: 'Noto Sans KR'; color: var(--pastel-pink); text-align: center; margin-bottom: 40px; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 15px 20px; margin-bottom: 10px; border-radius: 15px; }
        .sidebar a.active { background: linear-gradient(45deg, var(--neon-pink), #c8b6ff); color: white; }
        .main { margin-left: 280px; padding: 40px; width: 100%; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; }
        .menu-card { background: var(--glass); backdrop-filter: blur(10px); border-radius: 30px; padding: 30px 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid rgba(255,255,255,0.3); }
        .menu-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(255, 0, 127, 0.1); }
        .price { color: var(--neon-pink); font-weight: 600; font-size: 1.4rem; display: block; margin: 10px 0; }
        .btn-tambah { background: var(--neon-pink); color: white; padding: 12px 25px; border-radius: 15px; border: none; cursor: pointer; font-weight: 600; }
        .form-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px); z-index: 1000; justify-content: center; align-items: center; }
        .form-container { background: white; padding: 40px; border-radius: 30px; width: 400px; }
        input { width: 100%; padding: 12px; margin-bottom: 10px; border-radius: 12px; border: 1px solid #ddd; font-family: inherit; box-sizing: border-box; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>TASTEGARDEN</h2>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="menu-restoran.php" class="active"><i class="fa-solid fa-bowl-food"></i> Menu Restoran</a>
        <a href="pelanggan.php"><i class="fa-solid fa-users"></i> Pelanggan</a>
        <a href="transaksi.php"><i class="fa-solid fa-receipt"></i> Transaksi</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff4d4d;"><i class="fa-solid fa-power-off"></i> Logout</a>
    </div>

    <div class="main">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="margin:0;">Signature Menu ✨</h1>
                <p style="color: #888;">Daftar menu makanan tanpa pusing urusan foto</p>
            </div>
            <button class="btn-tambah" onclick="document.getElementById('m').style.display='flex'">+ Tambah Menu</button>
        </div>

        <div class="menu-grid">
            <?php
            $res = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id DESC");
            while($row = mysqli_fetch_array($res)) {
            ?>
            <div class="menu-card">
                <i class="fa-solid fa-utensils" style="font-size: 2rem; color: var(--pastel-pink); margin-bottom: 15px;"></i>
                <br>
                <span style="font-size: 0.75rem; color: #aaa; letter-spacing: 1px;"><?= $row['kode_barang'] ?></span>
                <h3 style="margin: 10px 0; color: var(--dark-korea);"><?= $row['nama_barang'] ?></h3>
                <span class="price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                <div style="background: #fdf0f4; color: var(--neon-pink); display: inline-block; padding: 5px 15px; border-radius: 10px; font-size: 0.85rem;">
                    Stok: <b><?= $row['stok'] ?></b> porsi
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <div id="m" class="form-overlay">
        <div class="form-container">
            <h2 style="color: var(--neon-pink); margin-top: 0;">New Menu ✨</h2>
            <form method="POST">
                <input type="text" name="kode_barang" placeholder="Kode Barang (Contoh: KRN-01)" required>
                <input type="text" name="nama_barang" placeholder="Nama Menu" required>
                <input type="number" name="harga" placeholder="Harga" required>
                <input type="number" name="stok" placeholder="Jumlah Stok" required>
                
                <button type="submit" name="tambah" class="btn-tambah" style="width:100%; margin-top: 10px;">Simpan Menu</button>
                <button type="button" onclick="document.getElementById('m').style.display='none'" style="width:100%; background:none; border:none; margin-top:10px; color:#aaa; cursor:pointer;">Batal</button>
            </form>
        </div>
    </div>

</body>
</html>