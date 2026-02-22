<?php
// admin_auth.php - Enhanced security for admin pages

function require_admin_login() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: admin_login.php");
        exit;
    }
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function validate_admin_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("CSRF token validation failed.");
        }
    }
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Auto-include this in all admin pages for security
function admin_security_headers() {
    header("X-Frame-Options: DENY");
    header("X-Content-Type-Options: nosniff");
    header("X-XSS-Protection: 1; mode=block");
}

// Call this function at the start of every admin page
function init_admin_page() {
    session_start();
    admin_security_headers();
    require_admin_login();
    generate_csrf_token();
}
?>