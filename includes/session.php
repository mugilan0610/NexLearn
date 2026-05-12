<?php
// session.php - Session management and security heartbeat
date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/db.php';

// Secure Session Configuration
$session_path = __DIR__ . '/../sessions';
if (!is_dir($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);

// Security Headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Log System Activity
 */
function log_activity($action, $user_id = null) {
    global $conn;
    $session_id = session_id();
    $token_id = $_SESSION['token_id'] ?? 'GUEST';
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    
    $sql = "INSERT INTO activity_logs (user_id, action, session_id, token_id, ip_address) VALUES (?, ?, ?, ?, ?)";
    executeQuery($sql, [$user_id, $action, $session_id, $token_id, $ip_address], "issss");
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['token_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        if (headers_sent()) {
            echo '<script>window.location.href="../auth/login.php";</script>';
            echo '<meta http-equiv="refresh" content="0;url=../auth/login.php">';
        } else {
            header("Location: ../auth/login.php");
        }
        exit();
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        if (headers_sent()) {
            echo '<script>window.location.href="../student/dashboard.php";</script>';
            echo '<meta http-equiv="refresh" content="0;url=../student/dashboard.php">';
        } else {
            header("Location: ../student/dashboard.php");
        }
        exit();
    }
}

function logout() {
    if (isLoggedIn()) {
        log_activity("Intelligence Session Terminated", $_SESSION['user_id']);
    }
    session_unset();
    session_destroy();
    if (headers_sent()) {
        echo '<script>window.location.href="../auth/login.php";</script>';
        echo '<meta http-equiv="refresh" content="0;url=../auth/login.php">';
    } else {
        header("Location: ../auth/login.php");
    }
    exit();
}

/**
 * CSRF Protection
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
