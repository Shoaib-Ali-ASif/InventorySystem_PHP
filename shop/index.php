<?php 
session_start();
include '../includes/load.php';

// Helper function to get cart total quantity
function get_cart_total_qty() {
    if (!isset($_SESSION['cart'])) return 0;
    return array_sum(array_column($_SESSION['cart'], 'qty'));
}

// Get cart total for display
function get_cart_total() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) return 0;
    global $db;
    $total = 0;
    foreach ($_SESSION['cart'] as $pid => $item) {
        $product = find_by_id("products", $pid);
        if ($product) {
            $total += $product['sale_price'] * $item['qty'];
        }
    }
    return $total;
}

// Get categories for filter
$categories = find_all('categories');

// Get products with filters
$category_filter = $_GET['category'] ?? '';
$search_query = $_GET['search'] ?? '';

$sql = "SELECT p.*, m.file_name, c.name AS category_name 
        FROM products p 
        LEFT JOIN media m ON p.media_id = m.id
        LEFT JOIN categories c ON p.categorie_id = c.id
        WHERE 1=1";

if ($category_filter) {
    $category_filter = $db->escape($category_filter);
    $sql .= " AND c.id = '$category_filter'";
}

if ($search_query) {
    $search_query = $db->escape($search_query);
    $sql .= " AND p.name LIKE '%$search_query%'";
}

$sql .= " ORDER BY p.id DESC";

$products_result = $db->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zenith</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="header-container">
        <div class="header-left">
            <a href="../admin.php" class="back-btn" title="Back to Dashboard">
                <i class="fas fa-arrow-left"></i>
            </a>
            <a href="index.php" class="logo">
                <i class="fas fa-shopping-bag"></i>
                <span>Inventory System</span>
            </a>
        </div>

        <div class="search-bar">
            <i class="fas fa-search"></i>
            <form method="GET" action="index.php" style="display: inline;">
                <input type="text" name="search" placeholder="Search products..." 
                       value="<?php echo htmlspecialchars($search_query); ?>">
            </form>
        </div>

        <div class="header-actions">
            <div style="position: relative;">
                <button class="cart-btn" onclick="toggleCartDropdown()">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Cart</span>
                    <?php $cart_qty = get_cart_total_qty(); ?>
                    <?php if ($cart_qty > 0): ?>
                        <span class="cart-badge" id="cartBadge"><?php echo $cart_qty; ?></span>
                    <?php endif; ?>
                </button>

                <!-- Mini Cart Dropdown -->
                <div class="mini-cart" id="miniCart">
                    <div class="mini-cart-header">
                        <h3>Shopping Cart</h3>
                        <button class="mini-cart-close" onclick="toggleCartDropdown()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="mini-cart-content" id="miniCartContent">
                        <div class="mini-cart-empty">
                            <i class="fas fa-shopping-cart"></i>
                            <p>Your cart is empty</p>
                        </div>
                    </div>
                    <div class="mini-cart-footer">
                        <div class="mini-cart-total">
                            <span class="mini-cart-total-label">Total:</span>
                            <span class="mini-cart-total-amount" id="miniCartTotal">$0.00</span>
                        </div>
                        <a href="checkout.php" class="mini-cart-checkout-btn">
                            <i class="fas fa-arrow-right"></i> Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Welcome to Our Store</h1>
        <p class="hero-subtitle">Discover amazing products at unbeatable prices</p>
        <a href="#products" class="hero-cta">Shop Now <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<!-- FILTERS SECTION -->
<section class="filters-section">
    <div class="filters-container">
        <div class="filter-group">
            <span class="filter-label"><i class="fas fa-filter"></i> Filter by:</span>
            <form method="GET" action="index.php" style="display: inline;">
                <?php if ($search_query): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_query); ?>">
                <?php endif; ?>
                <select name="category" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" 
                                <?php echo ($category_filter == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        <div style="color: var(--text-light); font-size: 0.9rem;">
            <i class="fas fa-box"></i> 
            <?php echo $products_result->num_rows; ?> Products Found
        </div>
    </div>
</section>

<!-- PRODUCTS SECTION -->
<section class="products-section" id="products">
    <?php if ($products_result->num_rows > 0): ?>
        <div class="products-grid">
            <?php while ($product = $products_result->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <?php if ($product['file_name']): ?>
                            <img src="../uploads/products/<?php echo htmlspecialchars($product['file_name']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="product-image">
                        <?php else: ?>
                            <img src="../uploads/products/no_image.png" 
                                 alt="No image" 
                                 class="product-image">
                        <?php endif; ?>
                        
                        <?php if ($product['quantity'] > 0 && $product['quantity'] <= 10): ?>
                            <span class="product-badge">Low Stock</span>
                        <?php elseif ($product['quantity'] > 10): ?>
                            <span class="product-badge" style="background: var(--success-color);">In Stock</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <?php if ($product['category_name']): ?>
                            <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                        <?php endif; ?>

                        <div class="product-price-section">
                            <div class="product-price"><?php echo number_format($product['sale_price'], 2); ?></div>
                            
                            <div class="product-stock <?php 
                                echo $product['quantity'] > 10 ? 'in-stock' : 
                                    ($product['quantity'] > 0 ? 'low-stock' : 'out-of-stock'); 
                            ?>">
                                <i class="fas fa-box"></i> 
                                <?php if ($product['quantity'] > 0): ?>
                                    <?php echo $product['quantity']; ?> in stock
                                <?php else: ?>
                                    Out of stock
                                <?php endif; ?>
                            </div>

                            <?php if ($product['quantity'] > 0): ?>
                                <form onsubmit="addToCart(event, <?php echo $product['id']; ?>, <?php echo $product['quantity']; ?>)" class="add-to-cart-form">
                                    <select id="qty<?php echo $product['id']; ?>" class="product-quantity-select" required>
                                        <?php 
                                        $max_qty = min($product['quantity'], 10);
                                        for ($i = 1; $i <= $max_qty; $i++): 
                                        ?>
                                            <option value="<?php echo $i; ?>">Qty: <?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>

                                    <button type="submit" class="add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="add-to-cart-btn" disabled>
                                    <i class="fas fa-times-circle"></i> Out of Stock
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-search"></i>
            </div>
            <h2 class="empty-state-title">No Products Found</h2>
            <p class="empty-state-text">Try adjusting your search or filter criteria</p>
            <a href="index.php" class="empty-state-btn">View All Products</a>
        </div>
    <?php endif; ?>
</section>

<!-- JAVASCRIPT -->
<script>
    // Toggle mini cart dropdown
    function toggleCartDropdown() {
        const miniCart = document.getElementById('miniCart');
        miniCart.classList.toggle('active');
    }

    // Close cart when clicking outside
    document.addEventListener('click', function(event) {
        const miniCart = document.getElementById('miniCart');
        const cartBtn = document.querySelector('.cart-btn');
        
        if (!miniCart.contains(event.target) && !cartBtn.contains(event.target)) {
            miniCart.classList.remove('active');
        }
    });

    // Add to cart AJAX
    function addToCart(event, productId, maxQty) {
        event.preventDefault();
        const qtySelect = document.getElementById('qty' + productId);
        const qty = parseInt(qtySelect.value);
        const btn = event.target.querySelector('.add-to-cart-btn') || event.target;
        
        // Disable button and show loading
        const originalHTML = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="loading"></span> Adding...';

        fetch('cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + productId + '&quantity=' + qty + '&ajax=1'
        })
        .then(res => res.json())
        .then(data => {
            updateCartUI(data);
            // Show success feedback
            btn.innerHTML = '<i class="fas fa-check"></i> Added!';
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.disabled = false;
            }, 1500);
            
            // Open mini cart
            document.getElementById('miniCart').classList.add('active');
        })
        .catch(err => {
            console.error('Error adding to cart:', err);
            btn.innerHTML = originalHTML;
            btn.disabled = false;
            alert('Error adding item to cart. Please try again.');
        });
    }

    // Remove item from cart
    function removeItem(productId) {
        fetch('cart_remove.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + productId + '&ajax=1'
        })
        .then(res => res.json())
        .then(data => {
            updateCartUI(data);
        })
        .catch(err => {
            console.error('Error removing item:', err);
            alert('Error removing item. Please try again.');
        });
    }

    // Update cart UI
    function updateCartUI(data) {
        // Update cart badge
        const cartBadge = document.getElementById('cartBadge');
        const cartBtn = document.querySelector('.cart-btn');
        
        if (data.totalItems > 0) {
            if (!cartBadge) {
                const badge = document.createElement('span');
                badge.className = 'cart-badge';
                badge.id = 'cartBadge';
                cartBtn.appendChild(badge);
            }
            document.getElementById('cartBadge').textContent = data.totalItems;
        } else {
            if (cartBadge) cartBadge.remove();
        }

        // Update mini cart content
        const miniCartContent = document.getElementById('miniCartContent');
        const miniCartTotal = document.getElementById('miniCartTotal');
        
        if (data.items && data.items.length > 0) {
            let html = '';
            let total = data.total || 0;
            
            // Calculate total if not provided
            if (!total) {
                total = 0;
                data.items.forEach(item => {
                    total += (item.price || 0) * item.qty;
                });
            }
            
            data.items.forEach(item => {
                const itemTotal = (item.price || 0) * item.qty;
                
                html += `
                    <div class="mini-cart-item">
                        <img src="../uploads/products/${item.image || 'no_image.png'}" 
                             alt="${item.name}" 
                             class="mini-cart-item-img"
                             onerror="this.src='../uploads/products/no_image.png'">
                        <div class="mini-cart-item-info">
                            <div class="mini-cart-item-name">${item.name}</div>
                            <div class="mini-cart-item-details">
                                Qty: ${item.qty} × ${(item.price || 0).toFixed(2)}
                            </div>
                            <div class="mini-cart-item-actions">
                                <span class="mini-cart-item-price">${itemTotal.toFixed(2)}</span>
                                <button class="mini-cart-item-remove" onclick="removeItem(${item.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            miniCartContent.innerHTML = html;
            if (miniCartTotal) {
                miniCartTotal.textContent = '' + total.toFixed(2);
            }
        } else {
            miniCartContent.innerHTML = `
                <div class="mini-cart-empty">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Your cart is empty</p>
                </div>
            `;
            if (miniCartTotal) {
                miniCartTotal.textContent = '$0.00';
            }
        }
    }

    // Load cart on page load
    window.addEventListener('DOMContentLoaded', function() {
        fetch('cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'ajax=1'
        })
        .then(res => res.json())
        .then(data => {
            updateCartUI(data);
        })
        .catch(err => {
            console.error('Error loading cart:', err);
        });
    });
</script>

</body>
</html>
