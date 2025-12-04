<?php
session_start();
require_once __DIR__ . '/../core/auth.php';
require_login_redirect();

header('Content-Type: application/json');

echo json_encode([
    'role' => $_SESSION['user']['role'] ?? 'cashier'
]);
