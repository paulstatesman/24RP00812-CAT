<?php
require_once __DIR__ . '/../config/db.php';

function is_logged_in() {
    return isset($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function is_admin_user() {
    $user = $_SESSION['user'] ?? null;
    if (!$user) return false;
    try {
        $stmt = $GLOBALS['conn']->prepare('SELECT 1 FROM admins WHERE user_id = ? LIMIT 1');
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) return true;
    } catch (Throwable $e) {
        // ignore
    }
    return (($user['role'] ?? 'student') === 'admin');
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: /karongi-library/login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if (!is_admin_user()) {
        header('Location: /karongi-library/index.php');
        exit;
    }
}
?>
