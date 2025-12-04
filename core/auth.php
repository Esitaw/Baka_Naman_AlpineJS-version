<?php

require_once __DIR__ . '/dbConfig.php';

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function require_login_redirect() {
    if (!is_logged_in()) {
        header('Location: /public/login.php');
        exit;
    }
}

function require_login_json() {
    if (!is_logged_in()) {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Not logged in']);
        exit;
    }
}

function require_superadmin_redirect() {
    if (!is_logged_in() || ($_SESSION['user']['role'] ?? '') !== 'superadmin') {
        header('Location: /public/login.php');
        exit;
    }
}

function require_admin_or_superadmin() {
    require_login_redirect();
    if(!in_array($_SESSION['user']['role'], ['admin','superadmin'])) {
        header('Location: index.html');
        exit;
    }
}

