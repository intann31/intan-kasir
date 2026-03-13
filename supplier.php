<?php
session_start();
include 'koneksi.php'; 

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Deteksi struktur tabel supplier secara otomatis
$cek_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM supplier");
$kolom_db = [];
while($row = mysqli_fetch_assoc($cek_kolom)) { $kolom_db[] = $row['Field']; }

$col_pk   = $kolom_db[0]; 
$col_nama = in_array('nama_supplier', $kolom_db) ? 'nama_supplier' : $kolom_db[1];
$col_telp = in_array('telepon', $kolom_db) ? 'telepon' : (in_array('no_hp', $kolom_db) ? 'no_hp' : $kolom_db[2]);

// --- LOGIKA TAMBAH ---
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);
    $telp = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    mysqli_query($koneksi, "INSERT INTO supplier ($col_nama, $col_telp, alamat) VALUES ('$nama', '$telp', '$alamat')");
    header("Location: supplier.php"); exit;
}

// --- LOGIKA HAPUS ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM supplier WHERE $col_pk='$id'");
    header("Location: supplier.php"); exit;
}

// --- LOGIKA EDIT ---
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);
    $telp = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    mysqli_query($koneksi, "UPDATE supplier SET $col_nama='$nama', $col_telp='$telp', alamat='$alamat' WHERE $col_pk='$id'");
    header("Location: supplier.php"); exit;
}

// --- LOGIKA PENGELUARAN ---
if (isset($_POST['catat_pengeluaran'])) {
    $id_sup = $_POST['id_supplier'];
    $item = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $jumlah = (int)$_POST['jumlah'];
    $total = (int)$_POST['total_harga'];
    $tgl = date('Y-m-d');

    // Cek keberadaan tabel pengeluaran sebelum insert
    $val = mysqli_query($koneksi, "SHOW TABLES LIKE 'pengeluaran'");
    if(mysqli_num_rows($val) > 0) {
        mysqli_query($koneksi, "INSERT INTO pengeluaran (id_supplier, nama_item, jumlah, total_biaya, tanggal) 
                      VALUES ('$id_sup', '$item', '$jumlah', '$total', '$tgl')");
        echo "<script>alert('Pengeluaran berhasil dicatat!'); window.location='supplier.php';</script>";
    } else {
        echo "<script>alert('Error: Tabel pengeluaran belum dibuat di database!'); window.location='supplier.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Supplier Management | Dashgarden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #ff007f; --dark: #1a1a2e; --bg: #fdf0f4; }
        body { background: var(--bg); font-family: 'Poppins', sans-serif; display: flex; }
        .sidebar { width: 260px; background: var(--dark); min-height: 100vh; position: fixed; padding: 30px 20px; color: white; }
        .content { margin-left: 260px; width: 100%; padding: 40px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 25px; }
        .btn-pink { background: var(--primary); color: white; border-radius: 10px; border: none; padding: 10px 20px; }
        table { border-collapse: separate; border-spacing: 0 10px; width: 100%; }
        td { background: white; padding: 15px !important; vertical-align: middle; }
        .sidebar a { color: rgba(255,255,255,0.6); text-decoration: none; display: block; padding: 12px; border-radius: 10px; }
        .sidebar a.active { background: var(--primary); color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="text-center mb-5" style="color: #ffafcc; font-weight: 800;">DASHGARDEN</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="supplier.php" class="active">Supplier</a>
        <a href="transaksi.php">Transaksi</a>
    </nav>
</div>

<div class="content">
    <h2 class="mb-4">Master Supplier & Pengeluaran 🚛</h2>
    
    <div class="card p-4">
        <form action="" method="POST" class="row g-2">
            <div class="col-md-3"><input type="text" name="nama_supplier" class="form-control" placeholder="Nama Supplier" required></div>
            <div class="col-md-3"><input type="text" name="telepon" class="form-control" placeholder="Telepon" required></div>
            <div class="col-md-4"><input type="text" name="alamat" class="form-control" placeholder="Alamat" required></div>
            <div class="col-md-2"><button type="submit" name="tambah" class="btn btn-pink w-100">Simpan</button></div>
        </form>
    </div>

    <table>
        <thead>
            <tr style="color: #888; font-size: 0.9rem;">
                <th>ID</th>
                <th>NAMA SUPPLIER</th>
                <th>KONTAK</th>
                <th>ALAMAT</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = mysqli_query($koneksi, "SELECT * FROM supplier ORDER BY 1 DESC");
            while($d = mysqli_fetch_array($sql)) :
            ?>
            <tr>
                <td style="border-radius: 15px 0 0 15px;">#<?= $d[0] ?></td>
                <td><b><?= $d[$col_nama] ?></b></td>
                <td><?= $d[$col_telp] ?></td>
                <td><?= $d['alamat'] ?></td>
                <td style="border-radius: 0 15px 15px 0;">
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#outModal<?= $d[0] ?>"><i class="fa fa-shopping-cart"></i></button>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $d[0] ?>"><i class="fa fa-edit"></i></button>
                    <a href="?hapus=<?= $d[0] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')"><i class="fa fa-trash"></i></a>
                </td>
            </tr>

            <div class="modal fade" id="outModal<?= $d[0] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 20px;">
                        <form action="" method="POST">
                            <div class="modal-header border-0"><h5 class="modal-title">Belanja ke <?= $d[$col_nama] ?></h5></div>
                            <div class="modal-body">
                                <input type="hidden" name="id_supplier" value="<?= $d[0] ?>">
                                <input type="text" name="nama_barang" class="form-control mb-3" placeholder="Barang yang dibeli" required>
                                <div class="row">
                                    <div class="col-6"><input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required></div>
                                    <div class="col-6"><input type="number" name="total_harga" class="form-control" placeholder="Total Rp" required></div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" name="catat_pengeluaran" class="btn btn-pink">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editModal<?= $d[0] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 20px;">
                        <form action="" method="POST">
                            <div class="modal-header border-0"><h5 class="modal-title">Edit Supplier</h5></div>
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $d[0] ?>">
                                <input type="text" name="nama_supplier" class="form-control mb-2" value="<?= $d[$col_nama] ?>" required>
                                <input type="text" name="telepon" class="form-control mb-2" value="<?= $d[$col_telp] ?>" required>
                                <input type="text" name="alamat" class="form-control" value="<?= $d['alamat'] ?>" required>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" name="edit" class="btn btn-pink">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>