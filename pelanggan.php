<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "db_kasir");

// Proses Tambah Pelanggan
if (isset($_POST['tambah_pelanggan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telp = mysqli_real_escape_string($koneksi, $_POST['telp']);
    $jk = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']); // Tambahan Jenis Kelamin
    
    $query = "INSERT INTO pelanggan (nama, alamat, telp, jenis_kelamin) VALUES ('$nama', '$alamat', '$telp', '$jk')";
    
    if(mysqli_query($koneksi, $query)) {
        header("Location: pelanggan.php");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Proses Hapus Pelanggan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id='$id'");
    header("Location: pelanggan.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pelanggan - Tastegarden K-Food</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Noto+Sans+KR:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --neon-pink: #ff007f; --dark-korea: #1a1a2e; --soft-blue: #a2d2ff; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #fdf0f4; display: flex; }
        .sidebar { width: 280px; height: 100vh; background: var(--dark-korea); color: white; position: fixed; padding: 30px 20px; border-radius: 0 30px 30px 0; }
        .sidebar h2 { color: #ffafcc; text-align: center; margin-bottom: 40px; font-family: 'Noto Sans KR'; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 15px 20px; margin-bottom: 10px; border-radius: 15px; }
        .sidebar a.active { background: linear-gradient(45deg, var(--neon-pink), #c8b6ff); color: white; }
        .main { margin-left: 280px; padding: 40px; width: 100%; }
        .header-box { background: white; padding: 30px; border-radius: 25px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-tambah { background: var(--soft-blue); color: white; padding: 12px 25px; border-radius: 15px; border: none; cursor: pointer; font-weight: 600; }
        .table-container { background: white; padding: 30px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #aaa; border-bottom: 2px solid #f0f0f0; }
        td { padding: 15px; border-bottom: 1px solid #f9f9f9; }
        .avatar { width: 40px; height: 40px; background: #ffafcc; border-radius: 12px; display: inline-flex; justify-content: center; align-items: center; color: white; margin-right: 12px; font-weight: 600; }
        .btn-action { padding: 5px 10px; border-radius: 8px; text-decoration: none; font-size: 0.8rem; margin-right: 5px; }
        .btn-edit { background: #e3f2fd; color: #2196f3; }
        .btn-hapus { background: #ffebee; color: #f44336; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>TASTEGARDEN</h2>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="menu-restoran.php"><i class="fa-solid fa-bowl-food"></i> Menu Restoran</a>
        <a href="pelanggan.php" class="active"><i class="fa-solid fa-users"></i> Pelanggan</a>
        <a href="transaksi.php"><i class="fa-solid fa-receipt"></i> Transaksi</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff4d4d;"><i class="fa-solid fa-power-off"></i> Logout</a>
    </div>

    <div class="main">
        <div class="header-box">
            <h1>Pelanggan Setia ✨</h1>
            <button class="btn-tambah" onclick="document.getElementById('m').style.display='flex'">+ Tambah Pelanggan</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Profil</th>
                        <th>Jenis Kelamin</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id DESC");
                    while($row = mysqli_fetch_array($res)) {
                        $initial = strtoupper(substr($row['nama'], 0, 1));
                    ?>
                    <tr>
                        <td><div class="avatar"><?= $initial ?></div> <b><?= $row['nama'] ?></b></td>
                        <td><span style="color: var(--neon-pink); font-weight: bold;"><?= $row['jenis_kelamin'] ?></span></td>
                        <td><?= $row['telp'] ?></td>
                        <td><?= $row['alamat'] ?></td>
                        <td>
                            <a href="edit-pelanggan.php?id=<?= $row['id'] ?>" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                            <a href="pelanggan.php?hapus=<?= $row['id'] ?>" class="btn-action btn-hapus" onclick="return confirm('Hapus pelanggan ini?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="m" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); backdrop-filter:blur(5px); z-index:1000; justify-content:center; align-items:center;">
        <div style="background:white; padding:40px; border-radius:30px; width:400px;">
            <h2 style="margin-bottom:20px; color:var(--neon-pink);">New Customer</h2>
            <form method="POST">
                <input type="text" name="nama" placeholder="Nama Lengkap" style="width:100%; padding:12px; margin-bottom:15px; border-radius:10px; border:1px solid #ddd;" required>
                
                <select name="jenis_kelamin" style="width:100%; padding:12px; margin-bottom:15px; border-radius:10px; border:1px solid #ddd;" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>

                <input type="text" name="telp" placeholder="No Telepon" style="width:100%; padding:12px; margin-bottom:15px; border-radius:10px; border:1px solid #ddd;" required>
                <textarea name="alamat" placeholder="Alamat" style="width:100%; padding:12px; margin-bottom:15px; border-radius:10px; border:1px solid #ddd;" required></textarea>
                
                <button type="submit" name="tambah_pelanggan" class="btn-tambah" style="width:100%;">Simpan Data</button>
                <button type="button" onclick="document.getElementById('m').style.display='none'" style="width:100%; background:none; border:none; margin-top:10px; color:#aaa; cursor:pointer;">Batal</button>
            </form>
        </div>
    </div>

</body>
</html>