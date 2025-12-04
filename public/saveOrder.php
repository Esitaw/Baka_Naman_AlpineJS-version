<?php
session_start();
require_once __DIR__ . '/../core/dbConfig.php';
require_once __DIR__ . '/../core/orders.php';

header('Content-Type: application/json');

$cartRaw = $_POST['cart'] ?? null;
$total = floatval($_POST['total'] ?? 0);

if (!$cartRaw) { 
    echo json_encode(['error' => 'No cart']); 
    exit; 
}

$items = json_decode($cartRaw, true);
if (!is_array($items) || empty($items)) { 
    echo json_encode(['error' => 'Invalid cart']); 
    exit; 
}

$user_id = $_SESSION['user']['id'] ?? null;

try {
    $normalized = [];
    foreach ($items as $it) {
        $normalized[] = [
            'name' => $it['name'] ?? ($it['product_name'] ?? ''),
            'price' => $it['price'] ?? 0,
            'quantity' => $it['quantity'] ?? ($it['qty'] ?? 1)
        ];
    }

    $order_id = save_order_items($pdo, $normalized, $user_id);

    echo json_encode(['success' => true, 'message' => 'Order saved', 'order_id' => $order_id]);
} catch (Exception $e) {
    echo json_encode(['error' => 'Save failed: ' . $e->getMessage()]);
}
