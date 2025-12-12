<?php $user = current_user(); ?>
<?php
// Set timezone to Pakistan Standard Time
date_default_timezone_set('Asia/Karachi');

// FETCH LOW STOCK ITEMS (<=10)
$low_stock_items = find_by_sql("SELECT name, quantity FROM products WHERE quantity <= 10");
$low_count = count($low_stock_items);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>
    <?php if (!empty($page_title))
      echo remove_junk($page_title);
    elseif (!empty($user))
      echo ucfirst($user['name']);
    else
      echo "Inventory Management System"; ?>
  </title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" />
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.min.css" />
  <link rel="stylesheet" href="libs/css/main.css" />
  <style>
    /* Force select dropdown fix - highest priority override */
    select.form-control,
    select.form-control:focus,
    select.form-control:hover,
    select.form-control:active,
    select.form-control:visited {
      background: #ffffff !important;
      background-color: #ffffff !important;
      background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23667eea' d='M6 9L1 4h10z'/%3E%3C/svg%3E") !important;
      background-repeat: no-repeat !important;
      background-position: right 1rem center !important;
      background-size: 12px 12px !important;
      background-clip: padding-box !important;
      -webkit-background-clip: padding-box !important;
      padding-right: 2.5rem !important;
      appearance: none !important;
      -webkit-appearance: none !important;
      -moz-appearance: none !important;
      -ms-appearance: none !important;
      -o-appearance: none !important;
      border: 2px solid #e2e8f0 !important;
    }
    select.form-control:focus {
      background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23764ba2' d='M6 3l5 5H1z'/%3E%3C/svg%3E") !important;
      border-color: #667eea !important;
    }
    select::-ms-expand {
      display: none !important;
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Device Fingerprinting Script -->
  <script src="libs/js/device_fingerprint.js"></script>
  <!-- Session Activity Tracker (for logged-in users) -->
  <?php if ($session->isUserLoggedIn()): ?>
    <script src="libs/js/session_activity.js"></script>
  <?php endif; ?>

  <script>
    // Helper function to search for product in product page
    function searchProduct(productName) {
      // Store search term in sessionStorage to use in product.php
      sessionStorage.setItem('searchProduct', productName);
      window.location.href = 'product.php?name=' + encodeURIComponent(productName);
    }
  </script>

  <!-- Modern Notification & Dropdown Styles -->
  <style>
    .dropdown-menu {
      border-radius: 12px;
      border: none;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      padding: 0.5rem 0;
      margin-top: 0.75rem;
      background: white;
      min-width: 200px;
      overflow: hidden;
    }
    
    .dropdown-menu li a {
      padding: 0.875rem 1.25rem;
      color: var(--text-dark);
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 0.95rem;
      font-weight: 500;
    }
    
    .dropdown-menu li a:hover {
      background: linear-gradient(90deg, var(--bg-light) 0%, white 100%);
      color: var(--primary-color);
      padding-left: 1.5rem;
    }
    
    .dropdown-menu li a i,
    .dropdown-menu li a .glyphicon {
      color: var(--primary-color);
      width: 20px;
      text-align: center;
      font-size: 1rem;
    }
    
    .dropdown-menu li.divider {
      height: 1px;
      margin: 0.5rem 0;
      background: var(--border-color);
    }
    
    .dropdown-header {
      padding: 0.75rem 1.25rem;
      font-weight: 700;
      color: var(--text-dark);
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 0.5px;
      background: var(--bg-light);
    }
    
    .profile .dropdown-menu {
      right: 0;
      left: auto;
      min-width: 220px;
    }
    
    /* Dark Mode Toggle Button Styles */
    .dark-mode-toggle a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      color: white;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 2px solid rgba(255, 255, 255, 0.2);
    }
    
    .dark-mode-toggle a:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: scale(1.1) rotate(15deg);
      border-color: rgba(255, 255, 255, 0.3);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    .dark-mode-toggle a i {
      font-size: 1.1rem;
    }
  </style>
</head>


<body>
  <?php if ($session->isUserLoggedIn(true)): ?>
    <header id="header">
      <div class="logo pull-left"> Inventory System</div>
      <div class="header-content">
        <div class="header-date pull-left">
          <strong><?php echo date("F j, Y, g:i a"); ?></strong>
        </div>
        <div class="pull-right clearfix">
          <ul class="info-menu list-inline list-unstyled">

            <!-- 🔔 NOTIFICATION BELL -->
            <li class="notify dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false" title="Notifications">
                <i class="fa fa-bell notif-bell"></i>
                <?php if ($low_count > 0): ?>
                  <span class="notif-count"><?php echo $low_count; ?></span>
                <?php endif; ?>
              </a>

              <ul class="dropdown-menu" role="menu">
                <?php if ($low_count == 0): ?>
                  <li>
                    <a href="#">
                      <i class="fa fa-check-circle"></i>
                      No low stock items
                    </a>
                  </li>
                <?php else: ?>
                  <li class="dropdown-header">
                    <i class="fa fa-exclamation-triangle"></i>
                    Low Stock Items (<?php echo $low_count; ?>)
                  </li>
                  <li class="divider"></li>

                  <?php foreach ($low_stock_items as $item): ?>
                    <li>
                      <a href="product.php" onclick="searchProduct('<?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>'); return false;">
                        <i class="fa fa-box"></i>
                        <div style="flex: 1;">
                          <div style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($item['name']); ?></div>
                          <div style="font-size: 0.85rem; color: var(--text-light);">
                            Only <strong style="color: var(--danger-color);"><?php echo $item['quantity']; ?></strong> left in stock
                          </div>
                        </div>
                      </a>
                    </li>
                  <?php endforeach; ?>
                  
                  <li class="divider"></li>
                  <li>
                    <a href="product.php" style="text-align: center; font-weight: 600; color: var(--primary-color);">
                      <i class="fa fa-arrow-right"></i>
                      View All Products
                    </a>
                  </li>
                <?php endif; ?>
              </ul>
            </li>

            <!-- 🌙 DARK MODE TOGGLE -->
            <li class="dark-mode-toggle">
              <a href="#" id="dark-mode-toggle" title="Toggle Dark Mode">
                <i class="fa fa-moon"></i>
              </a>
            </li>




            <!-- USER PROFILE DROPDOWN -->
            <li class="profile">
              <a href="#" data-toggle="dropdown" class="toggle" aria-expanded="false">
                <img src="uploads/users/<?php echo $user['image']; ?>" alt="user-image" class="img-circle img-inline">
                <span><?php echo remove_junk(ucfirst($user['name'])); ?> <i class="caret"></i></span>
              </a>
              <ul class="dropdown-menu">
                <li>
                  <a href="profile.php?id=<?php echo (int) $user['id']; ?>">
                    <i class="glyphicon glyphicon-user"></i>
                    Profile
                  </a>
                </li>
                <li>
                  <a href="edit_account.php" title="edit account">
                    <i class="glyphicon glyphicon-cog"></i>
                    Settings
                  </a>
                </li>
                <li class="last">
                  <a href="logout.php">
                    <i class="glyphicon glyphicon-off"></i>
                    Logout
                  </a>
                </li>
              </ul>
            </li>

          </ul>
        </div>
      </div>
    </header>

    <div class="sidebar">
      <?php if ($user['user_level'] === '1'): ?>
        <?php include_once('admin_menu.php'); ?>

      <?php elseif ($user['user_level'] === '2'): ?>
        <?php include_once('special_menu.php'); ?>

      <?php elseif ($user['user_level'] === '3'): ?>
        <?php include_once('user_menu.php'); ?>

      <?php endif; ?>
    </div>
  <?php endif; ?>

  <div class="page">
    <div class="container-fluid">