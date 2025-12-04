<?php
require_once __DIR__ . '/../core/dbConfig.php';

$stmt = $pdo->query("SELECT id, name, price, image_path FROM products ORDER BY date_added DESC");
$rows = $stmt->fetchAll();

foreach ($rows as &$r) {
    if (empty($r['image_path'])) {
        $fallback = 'assets2/' . strtolower(preg_replace('/[^a-z0-9]+/', '_', $r['name'])) . '.jpg';
        if (file_exists(__DIR__ . '/../' . $fallback)) $r['image_path'] = $fallback;
        else $r['image_path'] = ''; // empty if not found
    }
}
header('Content-Type: application/json');
echo json_encode($rows);
