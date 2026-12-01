<?php
$cookieNama = 'nama_pengunjung';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'simpan';

    if ($aksi === 'hapus') {
        setcookie($cookieNama, '', [
            'expires' => time() - 3600,'path' => '/', 'httponly' => true, 'samesite' => 'Lax', ]);
    } else {
        $namaInput = trim($_POST['nama'] ?? '');
        if ($namaInput !== '') {
            setcookie($cookieNama, $namaInput, [ 'expires' => time() + (30 * 24 * 60 * 60), 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', ]);
        }
    }

    header('Location: sapaan.php');
    exit;
}

$namaTersimpan = $_COOKIE[$cookieNama] ?? '';
$namaAman = htmlspecialchars($namaTersimpan, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 3 - Sapaan Pengunjung</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 24px;">
    <h2>Sapaan Pengunjung</h2>

    <?php if ($namaTersimpan !== ''): ?>
        <p><strong>Selamat datang kembali, <?= $namaAman; ?></strong></p>
        <form method="post" action="sapaan.php">
            <button type="submit" name="aksi" value="hapus">Hapus Nama</button>
        </form>
        <hr style="margin: 20px 0;">
    <?php else: ?>
        <p>Halo pengunjung baru! Silakan masukkan namamu.</p>
    <?php endif; ?>

    <form method="post" action="sapaan.php">
        <label for="nama">Nama Pengunjung:</label><br>
        <input type="text" id="nama" name="nama" value="<?= $namaAman; ?>" required>
        <button type="submit" name="aksi" value="simpan">Simpan Nama</button>
    </form>
</body>
</html>