<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$koneksi = mysqli_connect("localhost", "root", "", "db_kasir");

// Ambil data statistik
$q_barang = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang");
$total_barang = mysqli_fetch_assoc($q_barang)['total'] ?? 0;

$q_pelanggan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan");
$total_pelanggan = mysqli_fetch_assoc($q_pelanggan)['total'] ?? 0;

$q_transaksi = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi");
$total_transaksi = mysqli_fetch_assoc($q_transaksi)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Tastegarden</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Noto+Sans+KR:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --neon-pink: #ff007f;
            --pastel-pink: #ffafcc;
            --dark-korea: #1a1a2e;
            --soft-purple: #c8b6ff;
        }

        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; display: flex; margin: 0; overflow-x: hidden; }

        /* Sidebar */
        .sidebar {
            width: 280px; height: 100vh; background: var(--dark-korea); color: white;
            position: fixed; padding: 30px 20px; border-radius: 0 30px 30px 0;
            display: flex; flex-direction: column;
        }

        .sidebar h2 { font-family: 'Noto Sans KR'; color: var(--pastel-pink); text-align: center; margin-bottom: 40px; }

        .sidebar a {
            color: rgba(255,255,255,0.7); text-decoration: none; display: block;
            padding: 15px 20px; margin-bottom: 8px; border-radius: 15px; transition: 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: linear-gradient(45deg, var(--neon-pink), var(--soft-purple));
            color: white; box-shadow: 0 5px 15px rgba(255, 0, 127, 0.3);
        }

        /* Main Content */
        .main { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }

        .welcome-card {
            background: white; padding: 30px; border-radius: 25px; margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-left: 8px solid var(--neon-pink);
            display: flex; justify-content: space-between; align-items: center;
        }

        /* Stats Cards (Now Clickable) */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }

        .stat-link { text-decoration: none; color: inherit; }

        .stat-item {
            background: white; padding: 30px; border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03); transition: 0.3s;
            position: relative; overflow: hidden; border: 1px solid transparent;
        }

        .stat-item:hover { transform: translateY(-8px); border-color: var(--pastel-pink); }

        .stat-item i {
            position: absolute; right: -10px; bottom: -10px;
            font-size: 5rem; color: var(--pastel-pink); opacity: 0.15;
        }

        .stat-item h3 { font-size: 0.85rem; color: #888; text-transform: uppercase; }
        .stat-item p { font-size: 2rem; font-weight: 600; margin-top: 5px; }

        /* Logout Positioning */
        .btn-logout { margin-top: auto; color: #ff4d4d !important; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>TASTEGARDEN</h2>
        <a href="dashboard.php" class="active"><i class="fa-solid fa-house-chimney"></i> Dashboard</a>
        <a href="menu-restoran.php"><i class="fa-solid fa-bowl-food"></i> Menu Restoran</a>
        <a href="pelanggan.php"><i class="fa-solid fa-users-viewfinder"></i> Pelanggan</a>
        <a href="transaksi.php"><i class="fa-solid fa-cash-register"></i> Transaksi</a>
        <a href="supplier.php"><i class="fa-solid fa-truck-ramp-box"></i> Supplier</a>
        <a href="logout.php" class="btn-logout"><i class="fa-solid fa-power-off"></i> Logout</a>
    </div>

    <div class="main">
        <div class="welcome-card">
            <div>
                <h1>Annyeong, <?php echo $_SESSION['username']; ?>! ✨</h1>
                <p>Hari ini restoran terlihat sibuk, semangat ya!</p>
            </div>
            <i class="fa-solid fa-star" style="color: var(--pastel-pink); font-size: 2rem;"></i>
        </div>

        <div class="stats-grid">
            <a href="menu-restoran.php" class="stat-link">
                <div class="stat-item">
                    <i class="fa-solid fa-utensils"></i>
                    <h3>Menu Makanan</h3>
                    <p><?php echo $total_barang; ?></p>
                </div>
            </a>

            <a href="pelanggan.php" class="stat-link">
                <div class="stat-item">
                    <i class="fa-solid fa-heart"></i>
                    <h3>Total Pelanggan</h3>
                    <p><?php echo $total_pelanggan; ?></p>
                </div>
            </a>

            <a href="transaksi.php" class="stat-link">
                <div class="stat-item">
                    <i class="fa-solid fa-receipt"></i>
                    <h3>Transaksi Selesai</h3>
                    <p><?php echo $total_transaksi; ?></p>
                </div>
            </a>
        </div>

        <div style="margin-top: 40px; background: white; padding: 30px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <h2 style="font-size: 1.1rem; margin-bottom: 20px; font-family: 'Noto Sans KR';">🚀 Akses Cepat</h2>
            <div style="display: flex; gap: 10px;">
                <a href="transaksi.php" class="stat-link" style="background: var(--soft-purple); color: white; padding: 10px 20px; border-radius: 12px; font-size: 0.9rem;">+ Buat Transaksi Baru</a>
                <a href="menu-restoran.php" class="stat-link" style="background: var(--pastel-pink); color: white; padding: 10px 20px; border-radius: 12px; font-size: 0.9rem;">+ Tambah Menu</a>
            </div>
        </div>
    </div>

</body>
</html>