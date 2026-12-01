<?php
require_once 'koneksi.php';
require_once 'auth.php';

requireRole(['admin', 'editor', 'viewer']);

$role = strtolower((string) ($_SESSION['role'] ?? 'viewer'));
$namaUser = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Pengguna';
$bisaTulis = in_array($role, ['admin', 'editor'], true);
$bisaHapus = ($role === 'admin');

// 1. Proses Create (admin & editor)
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

// 2. Proses Update (admin & editor)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'update') {
    if (!$bisaTulis) {
        http_response_code(403);
        exit("Akses ubah data ditolak.");
    }

    $id    = (int) ($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi   = trim($_POST['isi'] ?? '');

    if ($id > 0 && $judul !== '' && $isi !== '') {
        $stmt = $conn->prepare("UPDATE item_konten SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: crud.php?pesan=diubah");
        exit;
    }
}

// 3. Proses Delete (khusus admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'delete') {
    if (!$bisaHapus) {
        http_response_code(403);
        exit("Hanya admin yang boleh menghapus data.");
    }

    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM item_konten WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        header("Location: crud.php?pesan=dihapus");
        exit;
    }
}

// 4. Ambil data untuk form edit jika tombol Edit diklik
$dataEdit = null;
if ($bisaTulis && isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    if ($editId > 0) {
        $stmt = $conn->prepare("SELECT id, judul, isi FROM item_konten WHERE id = ?");
        $stmt->bind_param("i", $editId);
        $stmt->execute();
        $resEdit = $stmt->get_result();
        $dataEdit = $resEdit->fetch_assoc() ?: null;
        $stmt->close();
    }
}

// 5. Ambil semua data untuk ditampilkan (Read)
$result = $conn->query("SELECT id, judul, isi, dibuat_oleh, created_at FROM item_konten ORDER BY id DESC");
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data CRUD</title>
</head>
<body>
    <h2>Manajemen Data (<?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?>)</h2>
    <p>Login sebagai: <strong><?= htmlspecialchars((string) $namaUser, ENT_QUOTES, 'UTF-8') ?></strong></p>

    <?php if ($pesan !== ''): ?>
        <p><strong>Status:</strong> Data berhasil <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>.</p>
    <?php endif; ?>

    <?php if ($bisaTulis && $dataEdit): ?>
        <h3>Edit Data #<?= (int) $dataEdit['id'] ?></h3>
        <form method="POST" action="crud.php">
            <input type="hidden" name="aksi" value="update">
            <input type="hidden" name="id" value="<?= (int) $dataEdit['id'] ?>">
            <div>
                <label>Judul:</label><br>
                <input type="text" name="judul" value="<?= htmlspecialchars((string) $dataEdit['judul'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div>
                <label>Isi:</label><br>
                <textarea name="isi" required><?= htmlspecialchars((string) $dataEdit['isi'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <button type="submit">Update</button>
            <a href="crud.php">Batal</a>
        </form>
        <hr>
    <?php elseif ($bisaTulis): ?>
        <h3>Tambah Data</h3>
        <form method="POST" action="crud.php">
            <input type="hidden" name="aksi" value="create">
            <div>
                <label>Judul:</label><br>
                <input type="text" name="judul" placeholder="Judul" required>
            </div>
            <div>
                <label>Isi:</label><br>
                <textarea name="isi" placeholder="Isi data" required></textarea>
            </div>
            <button type="submit">Simpan</button>
        </form>
        <hr>
    <?php endif; ?>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Pembuat</th>
            <?php if ($bisaTulis || $bisaHapus): ?><th>Aksi</th><?php endif; ?>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= (int) $row['id'] ?></td>
            <td><?= htmlspecialchars((string) $row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $row['isi'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string) $row['dibuat_oleh'], ENT_QUOTES, 'UTF-8') ?></td>
            <?php if ($bisaTulis || $bisaHapus): ?>
            <td>
                <?php if ($bisaTulis): ?>
                    <a href="crud.php?edit=<?= (int) $row['id'] ?>">Edit</a>
                <?php endif; ?>
                <?php if ($bisaHapus): ?>
                    <form method="POST" action="crud.php" style="display:inline;">
                        <input type="hidden" name="aksi" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <button type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
                    </form>
                <?php endif; ?>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>

    <p>
        <a href="branda.php">Branda</a> |
        <a href="logout.php">Logout</a>
    </p>
</body>
</html>