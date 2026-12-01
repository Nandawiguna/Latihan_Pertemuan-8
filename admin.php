<?php
require_once 'koneksi.php';
require_once 'auth.php';

requireRole(['admin']);

$role = strtolower((string) ($_SESSION['role'] ?? 'admin'));
$namaUser = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Admin';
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body>
    <h2>Dashboard Admin</h2>
    <p>Login sebagai: <strong><?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8') ?></strong></p>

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

    <p>
        <a href="crud.php">Lihat Daftar CRUD</a> |
        <a href="logout.php">Logout</a>
    </p>
</body>
</html>