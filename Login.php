<?php
session_start();

$validUser = 'admin';
$validPass = '12345';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === $validUser && $password === $validPass) {
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        $_SESSION['last_activity'] = time();
        $_SESSION['ua_hash'] = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');

        header('Location: dasboard.php');
        exit;
    }

    $_SESSION['flash_error'] = 'Username atau password salah.';
    header('Location: login.php');
    exit;
}

$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Form Login</h2>

    <?php if ($flashError !== null): ?>
        <p style="color: red;"><strong><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8'); ?></strong></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <div>
            <label>Username:</label><br>
            <input type="text" name="username" required>
        </div><br>
        <div>
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>