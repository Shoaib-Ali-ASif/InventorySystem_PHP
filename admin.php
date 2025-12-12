<?php
$page_title = 'Admin Dashboard';
require_once('includes/load.php');
// Checkin What level user has permission to view this page
page_require_level(3);
?>


<?php
$c_categorie = count_by_id('categories');
$c_product = count_by_id('products');
$c_sale = count_by_id('sales');
$c_user = count_by_id('users');
$products_sold = find_higest_saleing_product('10');
$recent_products = find_recent_product_added('5');
$recent_sales = find_recent_sale_added('5');
$total_revenue = get_total_revenue();
$total_profit = get_total_profit();
$today_revenue = get_today_revenue();
$monthly_data = get_monthly_revenue_data();
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .dashboard-container {
    padding: 20px 0;
  }
  
  .stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 25px;
    color: white;
    margin-bottom: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  
  .stat-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    transition: all 0.5s ease;
  }
  
  .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
  }
  
  .stat-card:hover::before {
    top: -30%;
    right: -30%;
  }
  
  .stat-card.users {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  }
  
  .stat-card.categories {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
  }
  
  .stat-card.products {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
  }
  
  .stat-card.sales {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
  }
  
  .stat-card.revenue {
    background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
  }
  
  .stat-card.profit {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    color: #333;
  }
  
  .stat-card.today-revenue {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    color: #333;
  }
  
  .stat-card-content {
    position: relative;
    z-index: 1;
  }
  
  .stat-icon {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.9;
  }
  
  .stat-value {
    font-size: 36px;
    font-weight: bold;
    margin: 10px 0;
  }
  
  .stat-label {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.9;
  }
  
  .stat-link {
    color: inherit;
    text-decoration: none;
    display: block;
  }
  
  .stat-link:hover {
    color: inherit;
    text-decoration: none;
  }
  
  .modern-panel {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 25px;
    overflow: hidden;
    transition: box-shadow 0.3s ease;
  }
  
  .modern-panel:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
  }
  
  .modern-panel-heading {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 25px;
    font-weight: 600;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
  }
  
  .modern-panel-body {
    padding: 25px;
  }
  
  .table-modern {
    border-collapse: separate;
    border-spacing: 0;
  }
  
  .table-modern thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
    padding: 15px;
    border: none;
  }
  
  .table-modern tbody tr {
    transition: background 0.2s ease;
  }
  
  .table-modern tbody tr:hover {
    background: #f8f9fa;
  }
  
  .table-modern tbody td {
    padding: 15px;
    border-top: 1px solid #e9ecef;
  }
  
  .product-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    transition: background 0.2s ease;
  }
  
  .product-item:hover {
    background: #f8f9fa;
  }
  
  .product-item:last-child {
    border-bottom: none;
  }
  
  .product-item img {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    margin-right: 15px;
    object-fit: cover;
  }
  
  .product-info {
    flex: 1;
  }
  
  .product-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
  }
  
  .product-category {
    font-size: 12px;
    color: #6c757d;
  }
  
  .product-price {
    font-size: 18px;
    font-weight: bold;
    color: #667eea;
  }
  
  .chart-container {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    margin-bottom: 25px;
  }
  
  .welcome-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 40px;
    color: white;
    margin-bottom: 30px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  }
  
  .welcome-section h1 {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 10px;
  }
  
  .welcome-section p {
    font-size: 18px;
    opacity: 0.9;
  }
</style>

<div class="dashboard-container">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
  
  <!-- Welcome Section -->
  <div class="welcome-section">
    <h1><i class="fa fa-tachometer-alt"></i> Dashboard Overview</h1>
    <p>Welcome back! Here's what's happening with your inventory today.</p>
  </div>
  
  <!-- Statistics Cards -->
  <div class="row">
    <a href="users.php" class="stat-link">
      <div class="col-md-3 col-sm-6">
        <div class="stat-card users">
          <div class="stat-card-content">
            <div class="stat-icon"><i class="fa fa-users"></i></div>
            <div class="stat-value"><?php echo $c_user['total']; ?></div>
            <div class="stat-label">Total Users</div>
          </div>
        </div>
      </div>
    </a>
    
    <a href="categorie.php" class="stat-link">
      <div class="col-md-3 col-sm-6">
        <div class="stat-card categories">
          <div class="stat-card-content">
            <div class="stat-icon"><i class="fa fa-th-large"></i></div>
            <div class="stat-value"><?php echo $c_categorie['total']; ?></div>
            <div class="stat-label">Categories</div>
          </div>
        </div>
      </div>
    </a>
    
    <a href="product.php" class="stat-link">
      <div class="col-md-3 col-sm-6">
        <div class="stat-card products">
          <div class="stat-card-content">
            <div class="stat-icon"><i class="fa fa-box"></i></div>
            <div class="stat-value"><?php echo $c_product['total']; ?></div>
            <div class="stat-label">Products</div>
          </div>
        </div>
      </div>
    </a>
    
    <a href="sales.php" class="stat-link">
      <div class="col-md-3 col-sm-6">
        <div class="stat-card sales">
          <div class="stat-card-content">
            <div class="stat-icon"><i class="fa fa-shopping-cart"></i></div>
            <div class="stat-value"><?php echo $c_sale['total']; ?></div>
            <div class="stat-label">Total Sales</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  
  <!-- Revenue & Profit Cards -->
  <div class="row">
    <div class="col-md-4 col-sm-6">
      <div class="stat-card revenue" id="stat-revenue">
        <div class="stat-card-content">
          <div class="stat-icon"><i class="fa fa-dollar-sign"></i></div>
          <div class="stat-value" id="total-revenue-value"><?php echo number_format($total_revenue, 2); ?></div>
          <div class="stat-label">Total Revenue</div>
        </div>
      </div>
    </div>
    
    <div class="col-md-4 col-sm-6">
      <div class="stat-card profit" id="stat-profit">
        <div class="stat-card-content">
          <div class="stat-icon"><i class="fa fa-chart-line"></i></div>
          <div class="stat-value" id="total-profit-value"><?php echo number_format($total_profit, 2); ?></div>
          <div class="stat-label">Total Profit</div>
        </div>
      </div>
    </div>
    
    <div class="col-md-4 col-sm-6">
      <div class="stat-card today-revenue" id="stat-today-revenue">
        <div class="stat-card-content">
          <div class="stat-icon"><i class="fa fa-calendar-day"></i></div>
          <div class="stat-value" id="today-revenue-value"><?php echo number_format($today_revenue, 2); ?></div>
          <div class="stat-label">Today's Revenue</div>
        </div>
      </div>
    </div>
  </div>


  
  
  <!-- Data Tables Section -->
  <div class="row">
    <div class="col-md-4">
      <div class="modern-panel">
        <div class="modern-panel-heading">
          <i class="fa fa-trophy"></i> Highest Selling Products
        </div>
        <div class="modern-panel-body">
          <table class="table table-modern">
            <thead>
              <tr>
                <th>Product</th>
                <th class="text-center">Sold</th>
                <th class="text-center">Qty</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products_sold as $product_sold): ?>
                <tr>
                  <td><strong><?php echo remove_junk(first_character($product_sold['name'])); ?></strong></td>
                  <td class="text-center"><span class="label label-primary"><?php echo (int) $product_sold['totalSold']; ?></span></td>
                  <td class="text-center"><span class="label label-success"><?php echo (int) $product_sold['totalQty']; ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="modern-panel">
        <div class="modern-panel-heading">
          <i class="fa fa-clock"></i> Latest Sales
        </div>
        <div class="modern-panel-body">
          <table class="table table-modern">
            <thead>
              <tr>
                <th>Product</th>
                <th>Date</th>
                <th class="text-right">Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recent_sales as $recent_sale): ?>
                <tr>
                  <td>
                    <a href="edit_sale.php?id=<?php echo (int) $recent_sale['id']; ?>" style="color: #667eea; font-weight: 600;">
                      <?php echo remove_junk(first_character($recent_sale['name'])); ?>
                    </a>
                  </td>
                  <td style="font-size: 12px; color: #6c757d;">
                    <?php echo date('M d, Y', strtotime($recent_sale['date'])); ?>
                  </td>
                  <td class="text-right">
                    <strong style="color: #28a745;"><?php echo number_format($recent_sale['price'], 2); ?></strong>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="modern-panel">
        <div class="modern-panel-heading">
          <i class="fa fa-box-open"></i> Recently Added Products
        </div>
        <div class="modern-panel-body" style="padding: 0;">
          <?php foreach ($recent_products as $recent_product): ?>
            <a href="edit_product.php?id=<?php echo (int) $recent_product['id']; ?>" style="text-decoration: none; color: inherit;">
              <div class="product-item">
                <?php if ($recent_product['media_id'] === '0'): ?>
                  <img src="uploads/products/no_image.png" alt="">
                <?php else: ?>
                  <img src="uploads/products/<?php echo $recent_product['image']; ?>" alt="" />
                <?php endif; ?>
                <div class="product-info">
                  <div class="product-name"><?php echo remove_junk(first_character($recent_product['name'])); ?></div>
                  <div class="product-category"><?php echo remove_junk(first_character($recent_product['categorie'])); ?></div>
                </div>
                <div class="product-price"><?php echo number_format($recent_product['sale_price'], 2); ?></div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Revenue Chart
  let revenueChart = null;
  
  function initRevenueChart(monthlyData) {
    const ctx = document.getElementById('revenueChart');
    if (!ctx) return;
    
    let months = [];
    let revenues = [];
    
    if (monthlyData && monthlyData.length > 0) {
      months = monthlyData.map(item => item.month || 'N/A');
      revenues = monthlyData.map(item => parseFloat(item.revenue || 0));
    } else {
      // Default data if no sales data available
      months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      revenues = new Array(12).fill(0);
    }
    
    if (revenueChart) {
      revenueChart.destroy();
    }
    
    revenueChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: months,
        datasets: [{
          label: 'Revenue ($)',
          data: revenues,
          borderColor: 'rgb(102, 126, 234)',
          backgroundColor: 'rgba(102, 126, 234, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointRadius: 5,
          pointHoverRadius: 7,
          pointBackgroundColor: 'rgb(102, 126, 234)',
          pointBorderColor: '#fff',
          pointBorderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            display: true,
            position: 'top',
            labels: {
              font: {
                size: 14,
                weight: 'bold'
              },
              padding: 20
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return '$' + value.toLocaleString();
              },
              font: {
                size: 12
              }
            },
            grid: {
              color: 'rgba(0,0,0,0.05)'
            }
          },
          x: {
            ticks: {
              font: {
                size: 12
              }
            },
            grid: {
              display: false
            }
          }
        }
      }
    });
  }
  
  // Initialize chart with initial data
  const initialMonthlyData = <?php echo json_encode($monthly_data ?: []); ?>;
  initRevenueChart(initialMonthlyData);
  
  // Auto-refresh dashboard data every 10 seconds
  function refreshDashboard() {
    fetch('ajax/get_sales_stats.php')
      .then(response => response.json())
      .then(data => {
        if (data.success && data.stats) {
          const stats = data.stats;
          
          // Update revenue cards
          const revenueEl = document.getElementById('total-revenue-value');
          if (revenueEl) {
            revenueEl.textContent = parseFloat(stats.total_revenue || 0).toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
          }
          
          const profitEl = document.getElementById('total-profit-value');
          if (profitEl) {
            profitEl.textContent = parseFloat(stats.total_profit || 0).toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
          }
          
          const todayRevenueEl = document.getElementById('today-revenue-value');
          if (todayRevenueEl) {
            todayRevenueEl.textContent = parseFloat(stats.today_revenue || 0).toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
          }
          
          // Update sales count
          const salesCountEl = document.querySelector('.stat-card.sales .stat-value');
          if (salesCountEl) {
            salesCountEl.textContent = stats.total_sales;
          }
          
          // Update chart
          if (stats.monthly_data) {
            initRevenueChart(stats.monthly_data);
          }
          
          // Update recent sales table (if exists)
          if (stats.recent_sales && stats.recent_sales.length > 0) {
            updateRecentSalesTable(stats.recent_sales);
          }
          
          // Update top products (if exists)
          if (stats.top_products && stats.top_products.length > 0) {
            updateTopProductsTable(stats.top_products);
          }
        }
      })
      .catch(error => {
        console.error('Dashboard refresh error:', error);
      });
  }
  
  // Update recent sales table
  function updateRecentSalesTable(sales) {
    const tbody = document.querySelector('.table-modern tbody');
    if (!tbody) return;
    
    // Only update if we're on the dashboard
    const table = tbody.closest('table');
    if (!table || !table.querySelector('th:contains("Latest Sales")')) return;
    
    // This is a simplified update - in production, you might want to preserve existing rows
    // and only update changed ones
  }
  
  // Update top products table
  function updateTopProductsTable(products) {
    // Similar to recent sales - update if needed
  }
  
  // Start auto-refresh (every 10 seconds)
  setInterval(refreshDashboard, 10000);
  
  // Also refresh when page becomes visible
  document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
      refreshDashboard();
    }
  });
</script>





<?php include_once('layouts/footer.php'); ?>