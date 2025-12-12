<?php
session_start();
include '../includes/load.php'; // DB and helpers

// Remove item via AJAX
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

// Return updated cart JSON for AJAX
$items = [];
$total = 0;

foreach ($_SESSION['cart'] as $pid => $item) {
    $p = find_by_id("products", $pid);
    if ($p) {
        // Get product image
        $image = 'no_image.png';
        if ($p['media_id'] && $p['media_id'] != '0') {
            $media = find_by_id("media", $p['media_id']);
            if ($media) {
                $image = $media['file_name'];
            }
        }
        
        $itemTotal = $p['sale_price'] * $item['qty'];
        $total += $itemTotal;
        
        $items[] = [
            "id" => $pid,
            "name" => $p['name'],
            "qty" => $item['qty'],
            "price" => floatval($p['sale_price']),
            "image" => $image
        ];
    }
}

echo json_encode([
    "success" => true,
    "totalItems" => array_sum(array_column($_SESSION['cart'], 'qty')),
    "total" => $total,
    "items" => $items
]);
exit;
