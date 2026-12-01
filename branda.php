<?php
require_once 'koneksi.php';
require_once 'auth.php';

requireRole(['viewer', 'editor']);

$role = strtolower((string) ($_SESSION['role'] ?? 'viewer'));
$nama = htmlspecialchars((string) ($_SESSION['nama'] ?? $_SESSION['username'] ?? 'Viewer'), ENT_QUOTES, 'UTF-8');
$roleAman = htmlspecialchars($role, ENT_QUOTES, 'UTF-8');

$result = $conn->query("SELECT id, judul, isi, dibuat_oleh, created_at FROM item_konten ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Branda</title>
</head>
<body>
    <h1>Halaman Branda</h1>
    <p>Selamat datang, <strong><?= $nama; ?></strong> (Role: <?= $roleAman; ?>)</p>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Pembuat</th>
            <th>Waktu</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= (int) $row['id']; ?></td>
            <td><?= htmlspecialchars((string) $row['judul'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?= nl2br(htmlspecialchars((string) $row['isi'], ENT_QUOTES, 'UTF-8')); ?></td>
            <td><?= htmlspecialchars((string) $row['dibuat_oleh'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?= htmlspecialchars((string) $row['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <p>
        <a href="crud.php">Buka Halaman CRUD</a>
        <?php if (in_array($role, ['editor', 'admin'], true)): ?>
            | <a href="editor.php">Tambah Data (Editor)</a>
        <?php endif; ?>
        | <a href="logout.php">Logout</a>
    </p>
</body>
</html>