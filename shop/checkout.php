<?php
session_start();
include '../includes/load.php';

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header('Location: index.php');
    exit;
}

// Fetch products info for items in cart
$products_in_cart = [];
$grand_total = 0;

foreach ($cart as $item) {
    $id = intval($item['product_id']);
    $product = find_by_id("products", $id);
    if ($product) {
        // Get product image
        $image = 'no_image.png';
        if ($product['media_id'] && $product['media_id'] != '0') {
            $media = find_by_id("media", $product['media_id']);
            if ($media) {
                $image = $media['file_name'];
            }
        }
        
        $qty = intval($item['qty']);
        $total = $product['sale_price'] * $qty;
        $grand_total += $total;
        
        $products_in_cart[] = [
            'product' => $product,
            'qty' => $qty,
            'total' => $total,
            'image' => $image
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Checkout - Modern Ecommerce Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="header-container">
        <a href="index.php" class="logo">
            <i class="fas fa-shopping-bag"></i>
            <span>Inventory System</span>
        </a>
        <div style="flex: 1;"></div>
        <a href="index.php" style="color: var(--text-dark); text-decoration: none; font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Continue Shopping
        </a>
    </div>
</header>

<!-- CHECKOUT SECTION -->
<div class="checkout-container">
    <div>
        <div class="checkout-header">
            <h1 class="checkout-title">Checkout</h1>
            <p style="color: var(--text-light);">Complete your order below</p>
        </div>

        <!-- Order Summary -->
        <div class="checkout-section">
            <h2 class="checkout-section-title">
                <i class="fas fa-shopping-cart"></i> Order Summary
            </h2>
            
            <div class="product-list">
                <?php foreach ($products_in_cart as $item): ?>
                    <div class="checkout-product-item">
                        <img src="../uploads/products/<?php echo htmlspecialchars($item['image']); ?>" 
                             alt="<?php echo htmlspecialchars($item['product']['name']); ?>" 
                             class="checkout-product-image"
                             onerror="this.src='../uploads/products/no_image.png'">
                        <div class="checkout-product-info">
                            <div class="checkout-product-name">
                                <?php echo htmlspecialchars($item['product']['name']); ?>
                            </div>
                            <div class="checkout-product-details">
                                Quantity: <?php echo $item['qty']; ?> × 
                                <?php echo number_format($item['product']['sale_price'], 2); ?>
                            </div>
                            <div class="checkout-product-price">
                                <?php echo number_format($item['total'], 2); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="checkout-total">
                <span class="checkout-total-label">Grand Total:</span>
                <span class="checkout-total-amount"><?php echo number_format($grand_total, 2); ?></span>
            </div>
        </div>

        <!-- Customer Information Form -->
        <div class="checkout-section">
            <h2 class="checkout-section-title">
                <i class="fas fa-user"></i> Customer Information
            </h2>

            <form method="POST" action="place_order.php" id="checkoutForm">
                <div class="form-group">
                    <label for="customer_name" class="form-label">
                        Full Name <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="customer_name" 
                           name="customer_name" 
                           class="form-input"
                           required 
                           placeholder="Enter your full name"
                           autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="customer_email" class="form-label">
                        Email Address <span class="required">*</span>
                    </label>
                    <input type="email" 
                           id="customer_email" 
                           name="customer_email" 
                           class="form-input"
                           required 
                           placeholder="your.email@example.com"
                           autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="customer_phone" class="form-label">
                        Phone Number <span class="required">*</span>
                    </label>
                    <input type="tel" 
                           id="customer_phone" 
                           name="customer_phone" 
                           class="form-input"
                           required 
                           placeholder="+1 (555) 123-4567"
                           autocomplete="tel">
                </div>

                <div class="form-group">
                    <label for="customer_address" class="form-label">
                        Shipping Address <span class="required">*</span>
                    </label>
                    <textarea id="customer_address" 
                              name="customer_address" 
                              class="form-textarea"
                              rows="4" 
                              required 
                              placeholder="Enter your complete shipping address including street, city, state, and zip code"
                              autocomplete="street-address"></textarea>
                </div>

                <div class="form-group">
                    <label for="customer_notes" class="form-label">
                        Order Notes (Optional)
                    </label>
                    <textarea id="customer_notes" 
                              name="customer_notes" 
                              class="form-textarea"
                              rows="3" 
                              placeholder="Any special instructions or notes for your order"></textarea>
                </div>

                <!-- Payment Method Section -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-credit-card"></i> Payment Method <span class="required">*</span>
                    </label>
                    <div class="payment-method-container">
                        <label class="payment-method-option">
                            <input type="radio" 
                                   name="payment_method" 
                                   value="cash_on_delivery" 
                                   checked 
                                   required
                                   id="payment_cod">
                            <div class="payment-method-card">
                                <div class="payment-method-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="payment-method-details">
                                    <div class="payment-method-name">Cash on Delivery</div>
                                    <div class="payment-method-description">Pay when you receive your order</div>
                                </div>
                                <div class="payment-method-check">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </label>
                    </div>
                    <div style="margin-top: 0.75rem; padding: 0.75rem; background: var(--bg-light); border-radius: 8px; font-size: 0.85rem; color: var(--text-light);">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Note:</strong> Payment will be collected upon delivery of your order.
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-lock"></i> Place Order
                </button>
            </form>
        </div>
    </div>

    <!-- Order Summary Sidebar -->
    <div>
        <div class="checkout-section" style="position: sticky; top: 100px;">
            <h2 class="checkout-section-title">
                <i class="fas fa-receipt"></i> Order Details
            </h2>
            
            <div style="margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; color: var(--text-light);">
                    <span>Items:</span>
                    <span style="color: var(--text-dark); font-weight: 600;">
                        <?php echo count($products_in_cart); ?>
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; color: var(--text-light);">
                    <span>Total Quantity:</span>
                    <span style="color: var(--text-dark); font-weight: 600;">
                        <?php echo array_sum(array_column($products_in_cart, 'qty')); ?>
                    </span>
                </div>
            </div>

            <div style="padding: 1.5rem; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border-radius: 12px; color: white; margin-bottom: 1.5rem;">
                <div style="font-size: 0.9rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Amount</div>
                <div style="font-size: 2rem; font-weight: 800;">
                    <?php echo number_format($grand_total, 2); ?>
                </div>
            </div>

            <div style="padding: 1rem; background: var(--bg-light); border-radius: 10px; font-size: 0.85rem; color: var(--text-light);">
                <i class="fas fa-info-circle"></i> 
                Your order will be processed immediately after submission. You will receive a confirmation email shortly.
            </div>
        </div>
    </div>
</div>

<script>
    // Form validation and submission
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.submit-btn');
        const originalHTML = submitBtn.innerHTML;
        
        // Disable button and show loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="loading"></span> Processing...';
        
        // Form will submit normally, button will reset if validation fails
        setTimeout(() => {
            if (!this.checkValidity()) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHTML;
            }
        }, 100);
    });

    // Phone number formatting
    document.getElementById('customer_phone').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 0) {
            if (value.length <= 3) {
                value = value;
            } else if (value.length <= 6) {
                value = value.slice(0, 3) + '-' + value.slice(3);
            } else {
                value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
            }
            e.target.value = value;
        }
    });
</script>

</body>
</html>
