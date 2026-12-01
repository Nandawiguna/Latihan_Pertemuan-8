<?php
session_start();

// Contoh kredensial uji coba (bisa dihubungkan ke tabel users di weeb_db)
$demoEmail = 'admin@example.com';
$demoPassword = 'password123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === $demoEmail && $password === $demoPassword) {
        $_SESSION['flash_sukses'] = 'Login berhasil! Selamat datang, ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '.';
        header('Location: login_flash.php');
        exit;
    } else {
        $_SESSION['flash'] = 'Login gagal! Email atau password salah.';
        header('Location: login_flash.php');
        exit;
    }
}

$flashError = $_SESSION['flash'] ?? null;
if (isset($_SESSION['flash'])) {
    unset($_SESSION['flash']);
}

$flashSukses = $_SESSION['flash_sukses'] ?? null;
if (isset($_SESSION['flash_sukses'])) {
    unset($_SESSION['flash_sukses']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2 - Flash Message</title>
</head>
<body>
    <h2>Form Login (Flash Message)</h2>

    <?php if ($flashError !== null): ?>
        <p style="color: red;"><strong><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8'); ?></strong></p>
    <?php endif; ?>

    <?php if ($flashSukses !== null): ?>
        <p style="color: green;"><strong><?= htmlspecialchars($flashSukses, ENT_QUOTES, 'UTF-8'); ?></strong></p>
    <?php endif; ?>

    <form method="post" action="login_flash.php">
        <div>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required>
        </div>
        <br>
        <div>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required>
        </div>
        <br>
        <button type="submit">Login</button>
    </form>

    <p><small>Akun uji: <code>admin@example.com</code> / <code>password123</code> ( input salah untuk memicu flash error).</small></p>
</body>
</html>