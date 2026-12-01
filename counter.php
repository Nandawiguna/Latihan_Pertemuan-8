<?php
session_start();

if (isset($_POST['reset'])) {
    $_SESSION['counter'] = 0;
    header('Location: counter.php');
    exit;
}

if (!isset($_SESSION['counter'])) {
    $_SESSION['counter'] = 0;
}

$_SESSION['counter']++;
$jumlahKunjungan = (int) $_SESSION['counter'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2 - Counter Kunjungan</title>
</head>
<body>
    <h2>Counter Kunjungan</h2>
    <p>Anda mengunjungi halaman ini <strong><?= $jumlahKunjungan; ?></strong> kali</p>

    <form method="post" action="counter.php">
        <button type="submit" name="reset" value="1">Reset</button>
    </form>
</body>
</html>