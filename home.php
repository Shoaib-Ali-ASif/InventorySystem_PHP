<?php
  $page_title = 'Home Page';
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
  
  $user = current_user();
  $c_product = count_by_id('products');
  $c_sale = count_by_id('sales');
  $recent_products = find_recent_product_added('6');
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .welcome-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    padding: 60px 40px;
    color: white;
    margin-bottom: 40px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
  }
  
  .welcome-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    animation: pulse 15s infinite;
  }
  
  @keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 0.3; }
  }
  
  .welcome-hero-content {
    position: relative;
    z-index: 1;
  }
  
  .welcome-hero h1 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 15px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
  }
  
  .welcome-hero p {
    font-size: 20px;
    opacity: 0.95;
    margin-bottom: 30px;
  }
  
  .quick-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
  }
  
  .quick-stat {
    text-align: center;
  }
  
  .quick-stat-value {
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 5px;
  }
  
  .quick-stat-label {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.9;
  }
  
  .feature-cards {
    margin-bottom: 30px;
  }
  
  .feature-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
    margin-bottom: 20px;
  }
  
  .feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  }
  
  .feature-icon {
    font-size: 48px;
    margin-bottom: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  
  .feature-card h3 {
    color: #333;
    font-weight: 600;
    margin-bottom: 15px;
  }
  
  .feature-card p {
    color: #6c757d;
    line-height: 1.6;
  }
  
  .products-section {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
  }
  
  .section-title {
    font-size: 28px;
    font-weight: 700;
    color: #333;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 3px solid #667eea;
  }
  
  .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
  }
  
  .product-card {
    background: #f8f9fa;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-decoration: none;
    color: inherit;
    display: block;
  }
  
  .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    text-decoration: none;
    color: inherit;
  }
  
  .product-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
    background: #e9ecef;
  }
  
  .product-info {
    padding: 15px;
  }
  
  .product-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    font-size: 14px;
  }
  
  .product-category {
    font-size: 12px;
    color: #6c757d;
    margin-bottom: 10px;
  }
  
  .product-price {
    font-size: 18px;
    font-weight: bold;
    color: #667eea;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!-- Welcome Hero Section -->
<div class="welcome-hero">
  <div class="welcome-hero-content">
    <h1><i class="fa fa-home"></i> Welcome, <?php echo remove_junk(ucfirst($user['name'])); ?>!</h1>
    <p>Your Inventory Management System Dashboard</p>
    <div class="quick-stats">
      <div class="quick-stat">
        <div class="quick-stat-value"><?php echo $c_product['total']; ?></div>
        <div class="quick-stat-label">Products</div>
      </div>
      <div class="quick-stat">
        <div class="quick-stat-value"><?php echo $c_sale['total']; ?></div>
        <div class="quick-stat-label">Total Sales</div>
      </div>
    </div>
  </div>
</div>

<!-- Feature Cards -->
<div class="row feature-cards">
  <div class="col-md-4">
    <div class="feature-card">
      <div class="feature-icon"><i class="fa fa-box"></i></div>
      <h3>Manage Products</h3>
      <p>View and manage your inventory products efficiently. Add, edit, or remove items with ease.</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="feature-card">
      <div class="feature-icon"><i class="fa fa-shopping-cart"></i></div>
      <h3>Track Sales</h3>
      <p>Monitor your sales performance and keep track of all transactions in real-time.</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="feature-card">
      <div class="feature-icon"><i class="fa fa-chart-bar"></i></div>
      <h3>View Reports</h3>
      <p>Access detailed reports and analytics to make informed business decisions.</p>
    </div>
  </div>
</div>

<!-- Recent Products Section -->
<?php if (!empty($recent_products)): ?>
<div class="products-section">
  <h2 class="section-title"><i class="fa fa-box-open"></i> Recently Added Products</h2>
  <div class="product-grid">
    <?php foreach ($recent_products as $recent_product): ?>
      <a href="edit_product.php?id=<?php echo (int) $recent_product['id']; ?>" class="product-card">
        <?php if ($recent_product['media_id'] === '0'): ?>
          <img src="uploads/products/no_image.png" alt="Product" class="product-image">
        <?php else: ?>
          <img src="uploads/products/<?php echo $recent_product['image']; ?>" alt="Product" class="product-image">
        <?php endif; ?>
        <div class="product-info">
          <div class="product-name"><?php echo remove_junk(first_character($recent_product['name'])); ?></div>
          <div class="product-category"><?php echo remove_junk(first_character($recent_product['categorie'])); ?></div>
          <div class="product-price">$<?php echo number_format($recent_product['sale_price'], 2); ?></div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
