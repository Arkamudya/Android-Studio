<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    die("Anda harus login dulu sebelum rental.");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id_ps = $_POST['id_ps'];
    $lama_sewa = $_POST['lama_sewa'];

    // Get PS info
    $stmt = $koneksi->prepare("SELECT nama_ps, harga_per_jam, status FROM ps_list WHERE id=?");
    $stmt->bind_param("i", $id_ps);
    $stmt->execute();
    $result = $stmt->get_result();
    $ps = $result->fetch_assoc();

    if ($ps['status'] != 'tersedia') {
        $error = "Maaf, PS yang Anda pilih sedang tidak tersedia.";
    } else {
        $harga_per_jam = $ps['harga_per_jam'];
        $total_asli = $harga_per_jam * $lama_sewa;

        // Calculate cashback
        $cashback = 0;
        if ($_SESSION['level'] == "reguler") {
            $cashback = $total_asli * 0.02; 
        } elseif ($_SESSION['level'] == "gold") {
            $cashback = $total_asli * 0.05; 
        }

        $total_bayar = $total_asli - $cashback;

        // Insert transaction
        $stmt = $koneksi->prepare("INSERT INTO transaksi 
            (user_id, id_ps, lama_sewa, total_bayar, cashback, total_asli, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'menunggu')");
        $stmt->bind_param("iddddd", $user_id, $id_ps, $lama_sewa, $total_bayar, $cashback, $total_asli);

        if ($stmt->execute()) {
            $transaksi_id = $koneksi->insert_id;
            
            // Update user level based on total transactions
            $cek = $koneksi->prepare("SELECT SUM(total_bayar) as total_transaksi FROM transaksi WHERE user_id=?");
            $cek->bind_param("i", $user_id);
            $cek->execute();
            $res = $cek->get_result()->fetch_assoc();
            $total_transaksi = $res['total_transaksi'];

            if ($total_transaksi >= 5000000 && $_SESSION['level'] != 'gold') {
                $koneksi->query("UPDATE users SET level='gold' WHERE id=$user_id");
                $_SESSION['level'] = "gold";
            } elseif ($total_transaksi >= 1000000 && $_SESSION['level'] == 'nonmember') {
                $koneksi->query("UPDATE users SET level='reguler' WHERE id=$user_id");
                $_SESSION['level'] = "reguler";
            }

            // Redirect to receipt page
            header("Location: struk.php?id=$transaksi_id");
            exit;
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Rental PS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>🎮 Form Rental PS</h2>
        
        <?php if (isset($error)): ?>
            <div style="background: #ffe6e6; color: #d63031; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <label>Pilih PlayStation</label>
            <select name="id_ps" required>
                <option value="">-- Pilih PS --</option>
                <?php
                $result = $koneksi->query("SELECT * FROM ps_list WHERE status='tersedia'");
                while ($row = $result->fetch_assoc()) {
                    $status_text = $row['status'] == 'tersedia' ? '✅ Tersedia' : '❌ Tidak Tersedia';
                    echo "<option value='{$row['id']}'>{$row['nama_ps']} - Rp" . number_format($row['harga_per_jam'], 0, ',', '.') . "/jam ($status_text)</option>";
                }
                ?>
            </select>

            <label>Lama Sewa (Jam)</label>
            <input type="number" name="lama_sewa" min="1" step="0.5" required placeholder="Contoh: 2 atau 2.5">

            <div style="background: #e8f4fd; padding: 15px; border-radius: 10px; text-align: left; margin: 15px 0;">
                <h4 style="margin: 0 0 10px 0; color: #0984e3;">💰 Info Cashback:</h4>
                <p style="margin: 5px 0; color: #555;">• Non Member: 0% cashback</p>
                <p style="margin: 5px 0; color: #555;">• Reguler: 2% cashback</p>
                <p style="margin: 5px 0; color: #555;">• Gold: 5% cashback</p>
                <p style="margin: 10px 0 0 0; font-size: 12px; color: #636e72;">Status Anda saat ini: <b><?= ucfirst($_SESSION['level']) ?></b></p>
            </div>

            <button type="submit">💳 Sewa Sekarang</button>
        </form>
        <br>
        <a href="dashboard.php">⬅️ Kembali ke Dashboard</a>
    </div>
</body>
</html>