<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkIdleTimeout(int $timeoutSeconds = 120): void
{
    if (!empty($_SESSION['is_login']) && isset($_SESSION['last_activity'])) {
        if ((time() - (int) $_SESSION['last_activity']) > $timeoutSeconds) {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),'',time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
            }
            session_destroy();
            header("Location: Formlogin.php?timeout=1");
            exit;
        }
    }

    if (!empty($_SESSION['is_login'])) {
        $_SESSION['last_activity'] = time();
    }
}

function requireRole(array $allowedRoles, int $timeoutSeconds = 120): void
{
    if (empty($_SESSION['is_login']) || empty($_SESSION['role'])) {
        header("Location: Formlogin.php");
        exit;
    }

    checkIdleTimeout($timeoutSeconds);

    $currentRole = strtolower((string) $_SESSION['role']);

    if ($currentRole === 'admin') {
        return;
    }

    $normalizedRoles = array_map('strtolower', $allowedRoles);

    if (!in_array($currentRole, $normalizedRoles, true)) {
        http_response_code(403);
        echo "<h2>403 - Akses Ditolak</h2>";
        echo "<p>Role <strong>" . htmlspecialchars($currentRole, ENT_QUOTES, 'UTF-8') . "</strong> tidak memiliki izin untuk mengakses halaman ini.</p>";
        echo '<p><a href="logout.php">Logout</a></p>';
        exit;
    }
}