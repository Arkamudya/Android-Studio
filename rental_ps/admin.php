<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $transaksi_id = $_POST['transaksi_id'];
        $action = $_POST['action'];
        
        if ($action == 'aktifkan') {
            // Activate PS session
            $stmt = $koneksi->prepare("UPDATE transaksi SET status='aktif', waktu_mulai=NOW() WHERE id=?");
            $stmt->bind_param("i", $transaksi_id);
            
            // Get PS ID and update its status
            $get_ps = $koneksi->prepare("SELECT id_ps FROM transaksi WHERE id=?");
            $get_ps->bind_param("i", $transaksi_id);
            $get_ps->execute();
            $ps_result = $get_ps->get_result()->fetch_assoc();
            
            if ($stmt->execute()) {
                // Update PS status to being used
                $koneksi->query("UPDATE ps_list SET status='digunakan' WHERE id=" . $ps_result['id_ps']);
                $message = "✅ Sesi PS berhasil diaktifkan!";
            }
        } elseif ($action == 'selesai') {
            // End PS session
            $stmt = $koneksi->prepare("UPDATE transaksi SET status='selesai', waktu_selesai=NOW() WHERE id=?");
            $stmt->bind_param("i", $transaksi_id);
            
            // Get PS ID and update its status
            $get_ps = $koneksi->prepare("SELECT id_ps FROM transaksi WHERE id=?");
            $get_ps->bind_param("i", $transaksi_id);
            $get_ps->execute();
            $ps_result = $get_ps->get_result()->fetch_assoc();
            
            if ($stmt->execute()) {
                // Update PS status to available
                $koneksi->query("UPDATE ps_list SET status='tersedia' WHERE id=" . $ps_result['id_ps']);
                $message = "🏁 Sesi PS berhasil diselesaikan!";
            }
        }
    }
}

// Get statistics
$stats = [];
$stats['total_users'] = $koneksi->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
$stats['active_sessions'] = $koneksi->query("SELECT COUNT(*) as count FROM transaksi WHERE status='aktif'")->fetch_assoc()['count'];
$stats['pending_sessions'] = $koneksi->query("SELECT COUNT(*) as count FROM transaksi WHERE status='menunggu'")->fetch_assoc()['count'];
$stats['total_revenue'] = $koneksi->query("SELECT SUM(total_bayar) as total FROM transaksi")->fetch_assoc()['total'] ?? 0;

// Get all transactions
$transactions = $koneksi->query("
    SELECT t.*, u.username, p.nama_ps 
    FROM transaksi t 
    JOIN users u ON t.user_id = u.id 
    JOIN ps_list p ON t.id_ps = p.id 
    WHERE t.status IN ('menunggu', 'aktif')
    ORDER BY t.status='menunggu' DESC, t.tanggal_transaksi DESC
")->fetch_all(MYSQLI_ASSOC);

// Get PS status
$ps_status = $koneksi->query("SELECT * FROM ps_list ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Rental PS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin">
    <div class="container admin-panel">
        <h2>🔧 Admin Panel - Rental PS</h2>
        <p>Selamat datang, <b><?= htmlspecialchars($_SESSION['username']) ?></b></p>
        
        <?php if (isset($message)): ?>
            <div class="notif"><?= $message ?></div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>👥 Total User</h4>
                <div class="stat-number"><?= $stats['total_users'] ?></div>
            </div>
            <div class="stat-card">
                <h4>🎮 Sesi Aktif</h4>
                <div class="stat-number"><?= $stats['active_sessions'] ?></div>
            </div>
            <div class="stat-card">
                <h4>⏳ Menunggu</h4>
                <div class="stat-number"><?= $stats['pending_sessions'] ?></div>
            </div>
            <div class="stat-card">
                <h4>💰 Total Revenue</h4>
                <div class="stat-number">Rp<?= number_format($stats['total_revenue'], 0, ',', '.') ?></div>
            </div>
        </div>
        
        <!-- PS Status -->
        <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 15px; margin: 20px 0;">
            <h3 style="color: #ffd700;">🎮 Status PlayStation</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <?php foreach ($ps_status as $ps): ?>
                    <div style="background: rgba(255,255,255,0.1); padding: 15px; border-radius: 10px;">
                        <h4 style="margin: 0; color: white;"><?= $ps['nama_ps'] ?></h4>
                        <p style="margin: 5px 0; color: #e0e0e0;">Rp<?= number_format($ps['harga_per_jam'], 0, ',', '.') ?>/jam</p>
                        <span class="status-<?= $ps['status'] == 'tersedia' ? 'selesai' : ($ps['status'] == 'digunakan' ? 'aktif' : 'menunggu') ?>">
                            <?= ucfirst($ps['status']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Active Transactions -->
        <h3 style="color: #ffd700;">📋 Kelola Transaksi</h3>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>PS</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Waktu Order</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $trans): ?>
                        <tr>
                            <td>#<?= str_pad($trans['id'], 6, '0', STR_PAD_LEFT) ?></td>
                            <td><?= htmlspecialchars($trans['username']) ?></td>
                            <td><?= $trans['nama_ps'] ?></td>
                            <td><?= $trans['lama_sewa'] ?> jam</td>
                            <td>Rp<?= number_format($trans['total_bayar'], 0, ',', '.') ?></td>
                            <td>
                                <span class="status-<?= $trans['status'] ?>">
                                    <?= ucfirst($trans['status']) ?>
                                </span>
                            </td>
                            <td><?= date('H:i d/m', strtotime($trans['tanggal_transaksi'])) ?></td>
                            <td>
                                <?php if ($trans['status'] == 'menunggu'): ?>
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="transaksi_id" value="<?= $trans['id'] ?>">
                                        <input type="hidden" name="action" value="aktifkan">
                                        <button type="submit" class="success" style="padding: 5px 10px; font-size: 12px;">
                                            ▶️ Aktifkan
                                        </button>
                                    </form>
                                <?php elseif ($trans['status'] == 'aktif'): ?>
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="transaksi_id" value="<?= $trans['id'] ?>">
                                        <input type="hidden" name="action" value="selesai">
                                        <button type="submit" class="danger" style="padding: 5px 10px; font-size: 12px;">
                                            ⏹️ Selesai
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #666;">
                                Tidak ada transaksi yang perlu dikelola
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="dashboard.php" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none;">
                🏠 Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>