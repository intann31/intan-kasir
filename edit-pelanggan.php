<?php
include 'koneksi.php';

// Ambil ID dari URL (Contoh: edit-pelanggan.php?id=3)
$id = $_GET['id']; 

// Ambil data pelanggan berdasarkan ID
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id='$id'");
$p = mysqli_fetch_assoc($query); // Variabel $p ini yang dipanggil di value input
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan - Tastegarden</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fdf0f4; padding: 50px; display: flex; justify-content: center; }
        .box { background: white; padding: 30px; border-radius: 20px; width: 350px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        h2 { color: #ff007f; text-align: center; }
        label { font-size: 0.9rem; color: #666; display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 10px; border: 1px solid #eee; box-sizing: border-box; }
        button { background: #ff007f; color: white; border: none; padding: 12px; width: 100%; border-radius: 10px; cursor: pointer; font-weight: bold; }
        .back { text-align: center; display: block; margin-top: 15px; color: #aaa; text-decoration: none; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="box">
    <h2>Edit Pelanggan ✨</h2>
    <form action="proses-edit-pelanggan.php" method="POST">
        <input type="hidden" name="id" value="<?= $p['id']; ?>"> 
        
       // Bagian input Nama Pelanggan
<input type="text" name="nama" value="<?= $p['nama']; ?>" required>

// Bagian input Telepon (sesuaikan name input dengan kolom database)
<input type="text" name="telp" value="<?= $p['telp']; ?>" required>
        <label>Alamat</label>
        <input type="text" name="alamat" value="<?= $p['alamat']; ?>" required>

        <button type="submit">Update Data</button>
        <a href="pelanggan.php" class="back">Kembali</a>
    </form>
</div>

</body>
</html>