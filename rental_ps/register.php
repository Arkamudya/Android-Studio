<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = $koneksi->prepare("INSERT INTO users (username, password, level) VALUES (?, ?, 'nonmember')");
    $sql->bind_param("ss", $username, $password);

    if ($sql->execute()) {
        $msg = "Akun berhasil dibuat. <a href='index.php'>Login sekarang</a>";
    } else {
        $msg = "Error: " . $sql->error;
    }
}
?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Register Akun</h2>
    <?php if (!empty($msg)) echo "<p style='color:blue;'>$msg</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
    <p>Sudah punya Akun? <a href="index.php">login</a></p>
</div>
