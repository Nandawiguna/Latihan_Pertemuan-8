<?php
$cookieName = 'tema';
$masaAktif30Hari = time() + (30 * 24 * 60 * 60);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $pilihanTema = ($_POST['tema'] ?? 'terang') === 'gelap' ? 'gelap' : 'terang';
        setcookie($cookieName, $pilihanTema, [ 'expires' => $masaAktif30Hari,'path' => '/', 'httponly' => true, 'samesite' => 'Lax', ]);
    } elseif ($aksi === 'reset') {
        setcookie($cookieName, '', [ 'expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', ]);
    }

    header('Location: tema.php');
    exit;
}

$temaAktif = $_COOKIE[$cookieName] ?? 'terang';
$bgColor = $temaAktif === 'gelap' ? '#1e1e1e' : '#ffffff';
$textColor = $temaAktif === 'gelap' ? '#f5f5f5' : '#111111';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 3 - Pilihan Tema</title>
</head>
<body style="background-color: <?= $bgColor; ?>; color: <?= $textColor; ?>; font-family: Arial, sans-serif; padding: 24px;">
    <h2>Pengaturan Tema (Cookie 30 Hari)</h2>
    <p>Tema aktif saat ini: <strong><?= htmlspecialchars($temaAktif, ENT_QUOTES, 'UTF-8'); ?></strong></p>

    <form method="post" action="tema.php">
        <label>
            <input type="radio" name="tema" value="terang" <?= $temaAktif === 'terang' ? 'checked' : ''; ?>>
            Terang
        </label>
        <label style="margin-left: 16px;">
            <input type="radio" name="tema" value="gelap" <?= $temaAktif === 'gelap' ? 'checked' : ''; ?>>
            Gelap
        </label>
        <br><br>
        <button type="submit" name="aksi" value="simpan">Simpan Tema</button>
        <button type="submit" name="aksi" value="reset">Reset</button>
    </form>

    <p style="margin-top: 24px;">
        <a href="Sapaan.php" style="color: inherit;">Berikutya</a>
    </p>
</body>
</html>