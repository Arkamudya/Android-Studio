<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$transaksi_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get transaction details
$stmt = $koneksi->prepare("
    SELECT t.*, p.nama_ps, p.harga_per_jam, u.username, u.level 
    FROM transaksi t 
    JOIN ps_list p ON t.id_ps = p.id 
    JOIN users u ON t.user_id = u.id 
    WHERE t.id = ? AND t.user_id = ?
");
$stmt->bind_param("ii", $transaksi_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit;
}

$transaksi = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembelian - Rental PS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="receipt">
            <h3>🎮 RENTAL PLAYSTATION</h3>
            <div style="text-align: center; margin-bottom: 20px;">
                <p style="margin: 5px 0;">Jl. Gaming Center No. 123</p>
                <p style="margin: 5px 0;">Telp: (021) 123-4567</p>
                <div class="receipt-divider"></div>
            </div>
            
            <div class="receipt-line">
                <span>No. Transaksi:</span>
                <span><b>#<?= str_pad($transaksi['id'], 6, '0', STR_PAD_LEFT) ?></b></span>
            </div>
            
            <div class="receipt-line">
                <span>Tanggal:</span>
                <span><?= date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])) ?></span>
            </div>
            
            <div class="receipt-line">
                <span>Customer:</span>
                <span><?= htmlspecialchars($transaksi['username']) ?></span>
            </div>
            
            <div class="receipt-line">
                <span>Jenis Member:</span>
                <span style="text-transform: uppercase; font-weight: bold;"><?= $transaksi['level'] ?></span>
            </div>
            
            <div class="receipt-divider"></div>
            
            <div class="receipt-line">
                <span>PlayStation:</span>
                <span><b><?= $transaksi['nama_ps'] ?></b></span>
            </div>
            
            <div class="receipt-line">
                <span>Harga per Jam:</span>
                <span>Rp<?= number_format($transaksi['harga_per_jam'], 0, ',', '.') ?></span>
            </div>
            
            <div class="receipt-line">
                <span>Lama Sewa:</span>
                <span><?= $transaksi['lama_sewa'] ?> Jam</span>
            </div>
            
            <div class="receipt-line">
                <span>Subtotal:</span>
                <span>Rp<?= number_format($transaksi['total_asli'], 0, ',', '.') ?></span>
            </div>
            
            <?php if ($transaksi['cashback'] > 0): ?>
            <div class="receipt-line">
                <span>Cashback (<?= $transaksi['level'] == 'reguler' ? '2%' : '5%' ?>):</span>
                <span style="color: #00b894;">-Rp<?= number_format($transaksi['cashback'], 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
            
            <div class="receipt-divider"></div>
            
            <div class="receipt-line receipt-total">
                <span>TOTAL BAYAR:</span>
                <span>Rp<?= number_format($transaksi['total_bayar'], 0, ',', '.') ?></span>
            </div>
            
            <div class="receipt-divider"></div>
            
            <div style="text-align: center; margin-top: 20px;">
                <?php if ($transaksi['status'] == 'menunggu'): ?>
                    <div style="background: #feca57; color: white; padding: 10px; border-radius: 10px; margin: 15px 0;">
                        <b>⏳ STATUS: MENUNGGU KONFIRMASI ADMIN</b>
                        <p style="font-size: 12px; margin: 5px 0 0 0;">Silakan tunggu admin mengaktifkan PS Anda</p>
                    </div>
                <?php elseif ($transaksi['status'] == 'aktif'): ?>
                    <div style="background: #00d2d3; color: white; padding: 10px; border-radius: 10px; margin: 15px 0;">
                        <b>✅ STATUS: SEDANG BERMAIN</b>
                        <p style="font-size: 12px; margin: 5px 0 0 0;">Selamat bermain!</p>
                    </div>
                <?php else: ?>
                    <div style="background: #55a3ff; color: white; padding: 10px; border-radius: 10px; margin: 15px 0;">
                        <b>🏁 STATUS: SELESAI</b>
                        <p style="font-size: 12px; margin: 5px 0 0 0;">Terima kasih telah menggunakan layanan kami</p>
                    </div>
                <?php endif; ?>
                
                <p style="font-size: 12px; color: #666; margin-top: 20px;">
                    Terima kasih atas kunjungan Anda!<br>
                    Simpan struk ini sebagai bukti transaksi
                </p>
            </div>
        </div>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="dashboard.php" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; margin: 10px;">🏠 Dashboard</a>
            <a href="rental_form.php" style="background: linear-gradient(135deg, #00d2d3 0%, #54a0ff 100%); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; margin: 10px;">🎮 Sewa Lagi</a>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <button onclick="window.print()" style="background: linear-gradient(135deg, #55a3ff 0%, #667eea 100%); color: white; padding: 10px 20px; border: none; border-radius: 20px; cursor: pointer;">🖨️ Cetak Struk</button>
        </div>
    </div>
    
    <style>
    @media print {
        body { background: white !important; }
        .container { box-shadow: none !important; }
        button, a { display: none !important; }
    }
    </style>
</body>
</html>