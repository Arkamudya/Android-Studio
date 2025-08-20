<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rental PS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <div class="container dashboard-container">
        <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username']); ?> 👋</h2>
        <p>Status Akun: <b><?= ucfirst($_SESSION['level']); ?></b></p>
        
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <div style="margin: 20px 0; padding: 15px; background: rgba(255, 215, 0, 0.2); border-radius: 10px;">
                <p style="color: #ffd700; font-weight: bold;">🔧 Admin Panel</p>
                <a href="admin_panel.php">Kelola Sistem</a>
            </div>
        <?php endif; ?>
        
        <div style="margin: 30px 0;">
            <a href="rental_form.php">🎮 Rental PS</a> | 
            <a href="laporan.php">📊 Laporan Transaksi</a> | 
            <a href="logout.php">🚪 Logout</a>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: rgba(255, 255, 255, 0.1); border-radius: 15px;">
            <p style="font-size: 14px; color: #e0e0e0;">
                Sistem Rental PlayStation - Nikmati pengalaman gaming terbaik!
            </p>
        </div>
    </div>
</body>
</html>