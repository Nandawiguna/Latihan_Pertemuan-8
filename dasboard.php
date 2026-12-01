<?php
session_start();

$idleTimeout = 600; // 2 menit = 120 detik
$currentUaHash = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Cek fingerprint User-Agent pada setiap request
if (!isset($_SESSION['ua_hash']) || !hash_equals($_SESSION['ua_hash'], $currentUaHash)) {
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['flash_error'] = 'Sesi Anda dihentikan karena perubahan User-Agent.';
    header('Location: login.php');
    exit;
}

// Cek idle timeout 2 menit
$now = time();
$lastActivity = $_SESSION['last_activity'] ?? 0;

if (($now - $lastActivity) > $idleTimeout) {
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['flash_error'] = 'Sesi Anda berakhir';
    header('Location: login.php');
    exit;
}

// Perbarui waktu aktivitas terakhir
$_SESSION['last_activity'] = $now;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
    <p>Sesi otomatis berakhir jika tidak ada aktivitas selama <strong>2 menit (120 detik)</strong>.</p>
    <p><a href="dashboard.php">Refresh Halaman</a> | <a href="logout.php">Logout</a></p>
</body>
</html>