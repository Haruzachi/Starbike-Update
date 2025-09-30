<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/../config/db.php";

function log_action($user_id, $role, $action) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO logs (user_id, role, action) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $role, $action);
    $stmt->execute();
    $stmt->close();
}