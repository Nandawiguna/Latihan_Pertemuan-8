<?php
$temaAktif = $_COOKIE['tema'] ?? 'terang';
$bgColor = $temaAktif === 'gelap' ? '#1e1e1e' : '#ffffff';
$textColor = $temaAktif === 'gelap' ? '#f5f5f5' : '#111111';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Lain - Tema Cookie</title>
</head>
<body style="background-color: <?= $bgColor; ?>; color: <?= $textColor; ?>; font-family: Arial, sans-serif; padding: 24px;">
    <h2>Halaman Lain</h2>
    <p>Warna latar halaman ini otomatis menyesuaikan cookie <code>tema</code> (saat ini: <strong><?= htmlspecialchars($temaAktif, ENT_QUOTES, 'UTF-8'); ?></strong>).</p>
    <p><a href="tema.php" style="color: inherit;">Kembali ke Pengaturan Tema</a></p>
</body>
</html>