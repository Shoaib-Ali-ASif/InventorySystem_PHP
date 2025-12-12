<?php
session_start();
include '../includes/load.php'; // DB and helper functions

// Ensure cart array exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Extract POST variables safely
$id = $_POST['product_id'] ?? null;
$qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
$isAjax = isset($_POST['ajax']) && $_POST['ajax'] == 1;

// If this is an add-to-cart action (product_id provided), update cart first
if ($id) {
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = ['product_id' => $id, 'qty' => $qty];
    } else {
        $_SESSION['cart'][$id]['qty'] += $qty;
    }
}

// If AJAX request, return cart JSON after updating
if ($isAjax) {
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
}

// If not AJAX, redirect user back to index page
header("Location: index.php");
exit;
