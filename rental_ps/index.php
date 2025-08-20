<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $koneksi->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $query->bind_param("ss", $username, $password);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();

        $_SESSION['user_id']  = $data['id'];         
        $_SESSION['username'] = $data['username'];
        $_SESSION['level']    = $data['level'];
        $_SESSION['role']     = $data['role'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Login gagal! Username / Password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental PS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>🎮 Login Rental PS</h2>
        <?php if (!empty($error)): ?>
            <div style="background: #ffe6e6; color: #d63031; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">🚪 Login</button>
        </form>
        
        <p>Belum punya akun? <a href="register.php">Register di sini</a></p>
    </div>
</body>
</html>