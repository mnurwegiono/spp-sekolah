<?php
require_once 'config.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Check role and redirect if not authorized
function requireRole($roles) {
    requireLogin();
    if (is_array($roles)) {
        if (!in_array($_SESSION['role'], $roles)) {
            header('Location: dashboard.php?error=unauthorized');
            exit;
        }
    } else {
        if ($_SESSION['role'] !== $roles) {
            header('Location: dashboard.php?error=unauthorized');
            exit;
        }
    }
}
?>
