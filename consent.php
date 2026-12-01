<?php
$cookieConsent = 'consent';
$satuTahun = time() + (365 * 24 * 60 * 60);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'setuju') {
        setcookie($cookieConsent, '1', [ 'expires' => $satuTahun, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax' ]);
    } elseif ($aksi === 'reset_consent') {
        setcookie($cookieConsent, '', [ 'expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'  ]);
    }

    header('Location: consent.php');
    exit;
}

$sudahSetuju = isset($_COOKIE[$cookieConsent]) && $_COOKIE[$cookieConsent] === '1';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 3 - Banner Persetujuan</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 24px; padding-bottom: 110px;">
    <h2>Halaman Utama</h2>
    <p>Status cookie <code>consent</code>: <strong><?= $sudahSetuju ? 'Sudah disetujui (1 tahun)' : 'Belum ada'; ?></strong></p>

    <?php if ($sudahSetuju): ?>
        <form method="post" action="consent.php">
            <button type="submit" name="aksi" value="reset_consent">Reset Persetujuan (Untuk Uji Ulang)</button>
        </form>
    <?php endif; ?>

    <?php if (!$sudahSetuju): ?>
        <div style="position: fixed; bottom: 0; left: 0; right: 0; background: #222; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px;">
            <span>Situs ini menggunakan cookie untuk meningkatkan pengalaman penggunaan.</span>
            <form method="post" action="consent.php" style="margin: 0;">
                <button type="submit" name="aksi" value="setuju" style="padding: 8px 16px; cursor: pointer;">Setuju</button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>