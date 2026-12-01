<?php
session_start();
require_once 'user.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: Formlogin.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

$userObj  = new User();
$dataUser = $userObj->getUserByEmail($email);

if ($dataUser && password_verify($pass, $dataUser['password'])) {
    session_regenerate_id(true);

    $_SESSION['is_login'] = true;
    $_SESSION['user_id']  = $dataUser['id'];
    $_SESSION['nama']     = $dataUser['nama'];
    $_SESSION['email']    = $dataUser['email'];
    $_SESSION['role']     = strtolower($dataUser['role']);
    $_SESSION['last_activity'] = time();

    switch ($_SESSION['role']) {
        case 'admin':
            header("Location: admin.php");
            break;
        case 'editor':
            header("Location: editor.php");
            break;
        case 'viewer':
        default:
            header("Location: branda.php");
            break;
    }
    exit;
} else {
    echo "Login gagal. Email atau password tidak valid.";
}