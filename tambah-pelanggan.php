<?php
include 'koneksi.php';
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan - Tastegarden</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #fdf0f4; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 450px; }
        h2 { color: #ff007f; margin-bottom: 25px; text-align: center; }
        label { font-size: 0.9rem; color: #666; font-weight: 600; }
        input, select, textarea { 
            width: 100%; padding: 12px; margin: 8px 0 20px 0; 
            border-radius: 12px; border: 1px solid #eee; background: #f9f9f9;
            box-sizing: border-box; outline: none;
        }
        .btn-simpan { 
            background: #ff007f; color: white; border: none; padding: 15px; 
            border-radius: 15px; cursor: pointer; width: 100%; font-weight: 600;
            transition: 0.3s; box-shadow: 0 5px 15px rgba(255, 0, 127, 0.2);
        }
        .btn-simpan:hover { background: #e60072; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="card">
        <h2>Tambah Pelanggan Baru ✨</h2>
        <form action="proses-tambah-pelanggan.php" method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Contoh: Intan Permata" required>
            
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
            
            <label>Nomor Telepon</label>
            <input type="text" name="telp" placeholder="0812xxxx" required>
            
            <label>Alamat Lengkap</label>
            <textarea name="alamat" rows="3" placeholder="Alamat rumah..." required></textarea>
            
            <button type="submit" class="btn-simpan">Simpan Data Pelanggan</button>
            <a href="pelanggan.php" style="display:block; text-align:center; margin-top:15px; color:#aaa; text-decoration:none; font-size: 0.9rem;">Batal & Kembali</a>
        </form>
    </div>
</body>
</html>