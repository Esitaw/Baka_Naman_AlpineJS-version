<?php

function save_order_items($pdo, $items, $user_id) {
    if (!$user_id) {
        throw new Exception('User not logged in');
    }

    if (!is_array($items) || empty($items)) {
        throw new Exception('No items to save');
    }

    // Calculate total
    $total = 0;
    foreach ($items as $item) {
        $total += ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
    }

    try {
        $pdo->beginTransaction();

        // Insert main order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
        $stmt->execute([$user_id, $total]);
        $order_id = $pdo->lastInsertId();

        // Insert each item
        $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)");
        foreach ($items as $item) {
            $stmtItem->execute([
                $order_id,
                $item['name'],
                $item['price'],
                $item['quantity']
            ]);
        }

        $pdo->commit();
        return $order_id;

    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}
