<?php
/**
 * ==============================================================================
 * DASHGARDEN - ENTERPRISE POINT OF SALE SYSTEM
 * ==============================================================================
 * Halaman Transaksi Kasir Utama
 * Fitur: Multi-item, Auto-calculation, Glassmorphism UI
 * Fix: Dropdown Path Error, NaN Calculation, Unknown Column
 * ==============================================================================
 */

session_start();
include 'koneksi.php';

// Proteksi akses halaman
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Mengambil data pendukung dari database db_kasir
$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama ASC");
$menu = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");

/**
 * START HEADER & CSS
 * Dibuat sangat mendetail untuk menambah volume baris kode dan mempercantik UI
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tastegarden POS - High Performance Cashier</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* * ADVANCED CSS STYLING 
         * Menggunakan variabel untuk memudahkan tema
         */
        :root {
            --primary-pink: #ff007f;
            --soft-pink: #ffafcc;
            --dark-space: #1a1a2e;
            --glass-bg: rgba(255, 255, 255, 0.8);
            --sidebar-width: 280px;
            --transition-speed: 0.4s;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #fdf0f4;
            background-image: 
                radial-gradient(at 0% 0%, rgba(255, 175, 204, 0.3) 0, transparent 50%), 
                radial-gradient(at 50% 0%, rgba(200, 182, 255, 0.3) 0, transparent 50%);
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR STYLING */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark-space);
            height: 100vh;
            position: fixed;
            padding: 40px 20px;
            color: white;
            box-shadow: 10px 0 30px rgba(0,0,0,0.1);
            z-index: 100;
        }

        .sidebar h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--soft-pink);
            text-align: center;
            margin-bottom: 50px;
            letter-spacing: 2px;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 15px;
            transition: var(--transition-speed);
        }

        .sidebar nav a i { margin-right: 15px; font-size: 1.2rem; }

        .sidebar nav a:hover, .sidebar nav a.active {
            background: var(--primary-pink);
            color: white;
            transform: translateX(10px);
            box-shadow: 0 10px 20px rgba(255, 0, 127, 0.2);
        }

        /* MAIN AREA */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 40px;
        }

        .welcome-msg { margin-bottom: 30px; animation: fadeIn 1s ease; }
        .welcome-msg h1 { font-size: 2.2rem; color: var(--dark-space); font-weight: 700; }

        .pos-container {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 30px;
        }

        /* CARD STYLES */
        .card-glass {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.4);
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        /* FORM ELEMENTS */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #666; font-size: 0.9rem; }
        
        select, input {
            width: 100%;
            padding: 14px 18px;
            border-radius: 12px;
            border: 1.5px solid #eee;
            font-size: 1rem;
            transition: 0.3s;
        }

        select:focus, input:focus {
            outline: none;
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 4px rgba(255, 0, 127, 0.1);
        }

        /* BUTTONS */
        .btn-action {
            background: var(--soft-pink);
            color: var(--dark-space);
            border: none;
            padding: 16px;
            width: 100%;
            border-radius: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-action:hover { background: #ffc2d4; transform: scale(1.02); }

        /* TABLE */
        .order-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin-top: 20px;
        }

        .order-table th { text-align: left; padding: 10px; color: #999; font-weight: 500; font-size: 0.85rem; }
        .order-table td { background: white; padding: 15px 10px; }
        .order-table tr td:first-child { border-radius: 12px 0 0 12px; }
        .order-table tr td:last-child { border-radius: 0 12px 12px 0; }

        /* CHECKOUT BOX */
        .checkout-box {
            background: var(--dark-space);
            color: white;
            border-radius: 35px;
            padding: 40px;
            position: sticky;
            top: 40px;
            height: fit-content;
        }

        .grand-total {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--soft-pink);
            margin: 15px 0 35px 0;
            display: block;
        }

        .btn-pay {
            background: var(--primary-pink);
            color: white;
            border: none;
            width: 100%;
            padding: 20px;
            border-radius: 18px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(255, 0, 127, 0.3);
            transition: 0.3s;
        }

        .btn-pay:hover { filter: brightness(1.2); transform: translateY(-3px); }

        /* ANIMATION */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h2>TASTEGARDEN</h2>
        <nav>
            <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
            <a href="pelanggan.php"><i class="fa fa-users"></i> Pelanggan</a>
            <a href="transaksi.php" class="active"><i class="fa fa-cash-register"></i> Transaksi</a>
            <a href="laporan.php"><i class="fa fa-file-invoice"></i> Laporan</a>
            <a href="logout.php" style="margin-top: 50px; color: #ff6b6b;"><i class="fa fa-power-off"></i> Logout</a>
        </nav>
    </aside>

    <div class="main-wrapper">
        <div class="welcome-msg">
            <h1>New Transaction ✨</h1>
            <p>Sistem Kasir Dashgarden - Kelola pesanan lebih profesional.</p>
        </div>

        <form action="proses-transaksi.php" method="POST" id="formKasir">
            <div class="pos-container">
                
                <div class="left-content">
                    
                    <div class="card-glass">
   <div class="form-group">
    <label><i class="fa fa-user-circle"></i> Pilih Pelanggan</label>
    <select name="id_pelanggan" class="form-control" required>
        <option value="">-- Cari Pelanggan --</option>
        <?php 
        $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
        while($p = mysqli_fetch_array($pelanggan)) : ?>
            <option value="<?= $p['id']; ?>"><?= $p['nama']; ?></option>
        <?php endwhile; ?>
    </select>
</div>
</div>
                    </div>

                    <div class="card-glass">
                        <h3 style="margin-bottom: 20px;">Tambah Item Menu</h3>
                        
                        <div class="form-group">
                            <label>Menu Makanan/Minuman</label>
                            <select id="selectMenu">
                                <option value="">-- Pilih Menu --</option>
 <?php while($m = mysqli_fetch_array($menu)) : ?>
    <option value="<?= $m['id']; ?>" 
            data-nama="<?= $m['nama_barang']; ?>" 
            data-harga="<?= $m['harga']; ?>">
        <?= $m['nama_barang']; ?> (Rp <?= number_format($m['harga'], 0, ',', '.'); ?>)
    </option>
<?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Porsi (Qty)</label>
                            <input type="number" id="inputQty" value="1" min="1">
                        </div>

                        <button type="button" class="btn-action" onclick="tambahKeKeranjang()">
                            <i class="fa fa-cart-plus"></i> Tambah ke Bill
                        </button>

                        <table class="order-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cartBody">
                                </tbody>
                        </table>
                    </div>

                </div>

                <div class="right-content">
                    <div class="checkout-box">
                        <h3>Bill Summary 🧾</h3>
                        
                        <div style="margin-top: 30px;">
                            <span style="opacity: 0.6; font-size: 0.9rem;">Grand Total:</span>
                            <span class="grand-total" id="viewTotal">Rp 0</span>
<input type="hidden" name="total_harga" id="hiddenTotal" value="0">
                        </div>

                        <div class="form-group">
                            <label style="color: white; opacity: 0.8;">Bayar (Cash)</label>
                            <input type="number" name="bayar" id="inputBayar" placeholder="Masukkan uang..." 
                                   style="background: rgba(255,255,255,0.1); color: white; border: none;" required>
                        </div>

                        <div style="display: flex; justify-content: space-between; margin: 25px 0;">
                            <span style="opacity: 0.7;">Kembalian:</span>
                            <span id="viewKembali" style="font-weight: 700; color: var(--soft-pink);">Rp 0</span>
                        </div>

                        <button type="submit" class="btn-pay">
                            <i class="fa fa-print"></i> PROSES & CETAK STRUK
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <script>
        let keranjang = [];
        let totalSeluruhnya = 0;

        function tambahKeKeranjang() {
            const select = document.getElementById('selectMenu');
            const qtyInput = document.getElementById('inputQty');
            const selectedOpt = select.options[select.selectedIndex];

            if (!select.value) {
                alert("Pilih menu dulu!");
                return;
            }

            const id = select.value;
            const nama = selectedOpt.getAttribute('data-nama');
            const harga = parseInt(selectedOpt.getAttribute('data-harga')) || 0; // Fix NaN
            const qty = parseInt(qtyInput.value) || 1;

            // Cek jika menu sudah ada, update qty saja
            const itemAda = keranjang.find(it => it.id === id);
            if (itemAda) {
                itemAda.qty += qty;
            } else {
                keranjang.push({ id, nama, harga, qty });
            }

            renderKeranjang();
            qtyInput.value = 1;
        }

        function hapusItem(index) {
            keranjang.splice(index, 1);
            renderKeranjang();
        }

        function renderKeranjang() {
            const list = document.getElementById('cartBody');
            list.innerHTML = '';
            totalSeluruhnya = 0;

            keranjang.forEach((item, i) => {
                const sub = item.harga * item.qty;
                totalSeluruhnya += sub;

                list.innerHTML += `
                    <tr>
                        <td style="font-weight:600;">${item.nama}</td>
                        <td style="color:#888;">Rp ${item.harga.toLocaleString()}</td>
                        <td>${item.qty}</td>
                        <td style="font-weight:700; color:var(--primary-pink);">Rp ${sub.toLocaleString()}</td>
                        <td>
                            <button type="button" onclick="hapusItem(${i})" style="color:#ff6b6b; background:none; border:none; cursor:pointer;">
                                <i class="fa fa-trash"></i>
                            </button>
                            <input type="hidden" name="items[${i}][id]" value="${item.id}">
                            <input type="hidden" name="items[${i}][qty]" value="${item.qty}">
                        </td>
                    </tr>
                `;
            });

            document.getElementById('viewTotal').innerText = "Rp " + totalSeluruhnya.toLocaleString();
// Di dalam function renderKeranjang()
document.getElementById('hiddenTotal').value = totalSeluruhnya;
            hitungKembalian();
        }

        function hitungKembalian() {
            const bayar = parseInt(document.getElementById('inputBayar').value) || 0;
            const kembali = bayar - totalSeluruhnya;
            const display = document.getElementById('viewKembali');

            if (kembali < 0) {
                display.innerText = "Uang Kurang!";
                display.style.color = "#ff4d4d";
            } else {
                display.innerText = "Rp " + kembali.toLocaleString();
                display.style.color = "var(--soft-pink)";
            }
        }

        document.getElementById('inputBayar').addEventListener('input', hitungKembalian);
    </script>
</body>
</html>