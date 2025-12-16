<?php
// basic auth helpers for session

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// small helpers
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        // redirect to ensure logged in status and access
        $redirect = urlencode($_SERVER['REQUEST_URI'] ?? '');
        header("Location: /final_project/frontend/login.php?redirect={$redirect}");
        exit;
    }
}

function current_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}
