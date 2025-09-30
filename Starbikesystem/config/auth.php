<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    
}
?><?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

/**
 * Require the user to be logged in
 */
function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: ./login.php"); // redirect to login if not logged in
        exit;
    }
}

/**
 * Require a specific role
 * @param string|array $roles Allowed role(s)
 */
function requireRole($roles) {
    requireLogin(); // must be logged in first
    
    if (is_string($roles)) {
        $roles = [$roles]; // allow single role as string
    }

    if (!in_array($_SESSION['user']['role'], $roles)) {
        // Redirect to a safe default (generic dashboard)
        header("Location: ./dashboard.php");
        exit;
    }
}