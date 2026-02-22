<?php
// auth.php - REMOVE session_start() from here
// session_start(); // ← REMOVE OR COMMENT OUT THIS LINE

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}
?>