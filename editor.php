<?php
require_once 'koneksi.php';
require_once 'auth.php';

requireRole(['editor']);

$role = strtolower((string) ($_SESSION['role'] ?? 'editor'));
$namaUser = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Editor';
$bisaTulis = in_array($role, ['admin', 'editor'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'create') {
    if (!$bisaTulis) {
        http_response_code(403);
        exit("Akses tambah data ditolak.");
    }

    $judul = trim($_POST['judul'] ?? '');
    $isi   = trim($_POST['isi'] ?? '');

    if ($judul !== '' && $isi !== '') {
        $stmt = $conn->prepare("INSERT INTO item_konten (judul, isi, dibuat_oleh) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $judul, $isi, $namaUser);
        $stmt->execute();
        $stmt->close();
        header("Location: crud.php?pesan=ditambah");
        exit;
    }
}

$namaAman = htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8');
$roleAman = htmlspecialchars((string) ($_SESSION['role'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Editor</title>
</head>
<body>
    <h1>Halaman Editor</h1>
    <p>Selamat datang, <strong><?= $namaAman; ?></strong> (Role: <?= $roleAman; ?>)</p>

    <form method="POST" action="">
        <input type="hidden" name="aksi" value="create">
        <div>
            <label>Judul:</label><br>
            <input type="text" name="judul" required>
        </div>
        <div>
            <label>Isi:</label><br>
            <textarea name="isi" required></textarea>
        </div>
        <button type="submit">Simpan Data</button>
    </form>

    <ul>
        <li><a href="crud.php">Lihat Daftar CRUD</a></li>
        <li><a href="branda.php">Buka Halaman Branda</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>