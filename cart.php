<?php
session_start();

$produkList = [
    1 => ['nama' => 'Keyboard Mechanical', 'harga' => 450000],
    2 => ['nama' => 'Mouse Wireless', 'harga' => 175000],
    3 => ['nama' => 'Mousepad XL', 'harga' => 85000],
    4 => ['nama' => 'USB Hub Type-C', 'harga' => 210000],
];

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $idProduk = (int) ($_POST['id_produk'] ?? 0);

    if ($aksi === 'tambah' && isset($produkList[$idProduk])) {
        $jumlahBaru = max(1, (int) ($_POST['jumlah'] ?? 1));
        $_SESSION['cart'][$idProduk] = ($_SESSION['cart'][$idProduk] ?? 0) + $jumlahBaru;
    } elseif ($aksi === 'hapus' && isset($_SESSION['cart'][$idProduk])) {
        unset($_SESSION['cart'][$idProduk]);
    } elseif ($aksi === 'kosongkan') {
        $_SESSION['cart'] = [];
    }

    header('Location: cart.php');
    exit;
}

$totalHarga = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2 - Keranjang Belanja</title>
</head>
<body>
    <h2>Daftar Produk</h2>
    <ul>
        <?php foreach ($produkList as $id => $item): ?>
            <li>
                <?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8'); ?>
                - Rp <?= number_format($item['harga'], 0, ',', '.'); ?>
                <form method="post" action="cart.php" style="display:inline;">
                    <input type="hidden" name="aksi" value="tambah">
                    <input type="hidden" name="id_produk" value="<?= $id; ?>">
                    <input type="number" name="jumlah" value="1" min="1" style="width:55px;">
                    <button type="submit">+ Keranjang</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <hr>

    <h2>Isi Keranjang</h2>
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Keranjang masih kosong.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $idProduk => $jumlah): ?>
                    <?php
                    if (!isset($produkList[$idProduk])) {
                        continue;
                    }
                    $produk = $produkList[$idProduk];
                    $jumlah = (int) $jumlah;
                    $subtotal = $produk['harga'] * $jumlah;
                    $totalHarga += $subtotal;
                    ?>
                    <tr>
                        <td><?= (int) $idProduk; ?></td>
                        <td><?= htmlspecialchars($produk['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></td>
                        <td><?= $jumlah; ?></td>
                        <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                        <td>
                            <form method="post" action="cart.php" style="display:inline;">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id_produk" value="<?= (int) $idProduk; ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4"><strong>Total Harga</strong></td>
                    <td colspan="2"><strong>Rp <?= number_format($totalHarga, 0, ',', '.'); ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <br>
        <form method="post" action="cart.php">
            <input type="hidden" name="aksi" value="kosongkan">
            <button type="submit">Kosongkan Keranjang</button>
        </form>
    <?php endif; ?>
</body>
</html>