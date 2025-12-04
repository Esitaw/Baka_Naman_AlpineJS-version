<?php
require_once __DIR__ . '/dbConfig.php';

function get_products($pdo) {
    $stmt = $pdo->query("SELECT id, name, price, image_path, date_added, added_by FROM products ORDER BY date_added DESC");
    return $stmt->fetchAll();
}

function add_product($pdo, $name, $price, $image_path = null, $added_by = null) {
    $stmt = $pdo->prepare("INSERT INTO products (name, price, image_path, added_by) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $price, $image_path, $added_by]);
    return $pdo->lastInsertId();
}
