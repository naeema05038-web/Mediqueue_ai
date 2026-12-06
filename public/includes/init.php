<?php
// public/includes/init.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function require_role($role) {
    require_login();
    if ($_SESSION['role'] !== $role && $_SESSION['role'] !== 'admin') {
        if ($_SESSION['role'] === 'staff') {
            header("Location: queue.php");
        } elseif ($_SESSION['role'] === 'patient') {
            header("Location: join.php");
        } else {
            header("Location: index.php");
        }
        exit;
    }
}

require_once __DIR__ . '/../../config/database.php'; 
?>