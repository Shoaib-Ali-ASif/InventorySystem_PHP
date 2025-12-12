<?php
$page_title = 'Vendor Management';
require_once('includes/load.php');
require_once('includes/vendor_functions.php');
page_require_level(3);

// Get search and filter parameters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$rating_filter = isset($_GET['min_rating']) ? $_GET['min_rating'] : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'name';
$sort_order = isset($_GET['order']) ? $_GET['order'] : 'ASC';

// Search vendors
$vendors = search_vendors($search, $status_filter, $rating_filter, $sort_by, $sort_order);
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .vendor-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 10px;
    margin-bottom: 25px;
  }
  
  .vendor-header h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
  }
  
  .search-filters {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  
  .filter-group {
    margin-bottom: 15px;
  }
  
  .filter-group label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 5px;
    display: block;
  }
  
  .vendor-table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  
  .vendor-table table {
    margin: 0;
  }
  
  .vendor-table thead {
    background: #f7fafc;
  }
  
  .vendor-table thead th {
    font-weight: 600;
    color: #2d3748;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
    padding: 15px;
    border-bottom: 2px solid #e2e8f0;
  }
  
  .vendor-table tbody tr {
    transition: background 0.2s ease;
  }
  
  .vendor-table tbody tr:hover {
    background: #f7fafc;
  }
  
  .vendor-table tbody td {
    padding: 15px;
    vertical-align: middle;
  }
  
  .rating-stars {
    color: #fbbf24;
    font-size: 16px;
  }
  
  .rating-value {
    font-weight: 600;
    color: #2d3748;
    margin-left: 5px;
  }
  
  .status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
  }
  
  .status-active {
    background: #c6f6d5;
    color: #22543d;
  }
  
  .status-inactive {
    background: #fed7d7;
    color: #742a2a;
  }
  
  .action-buttons {
    display: flex;
    gap: 5px;
  }
  
  .btn-action {
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 12px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  
  .btn-view {
    background: #4299e1;
    color: white;
  }
  
  .btn-view:hover {
    background: #3182ce;
  }
  
  .btn-edit {
    background: #48bb78;
    color: white;
  }
  
  .btn-edit:hover {
    background: #38a169;
  }
  
  .btn-delete {
    background: #f56565;
    color: white;
  }
  
  .btn-delete:hover {
    background: #e53e3e;
  }
  
  .sortable {
    cursor: pointer;
    user-select: none;
  }
  
  .sortable:hover {
    background: #edf2f7;
  }
  
  .sort-icon {
    margin-left: 5px;
    font-size: 10px;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!-- Header -->
<div class="vendor-header">
  <div class="row">
    <div class="col-md-8">
      <h1><i class="glyphicon glyphicon-briefcase"></i> Vendor Management</h1>
      <p style="margin: 10px 0 0 0; opacity: 0.9;">Manage all your vendors and suppliers</p>
    </div>
    <div class="col-md-4 text-right">
      <a href="add_vendor.php" class="btn btn-lg" style="background: white; color: #667eea; font-weight: 600; margin-top: 10px;">
        <i class="glyphicon glyphicon-plus"></i> Add New Vendor
      </a>
    </div>
  </div>
</div>

<!-- Search and Filters -->
<div class="search-filters">
  <form method="GET" action="vendors.php" class="form-inline">
    <div class="row">
      <div class="col-md-4">
        <div class="filter-group">
          <label>Search</label>
          <input type="text" class="form-control" name="search" 
                 value="<?php echo htmlspecialchars($search); ?>" 
                 placeholder="Search by name, contact, email...">
        </div>
      </div>
      
      <div class="col-md-2">
        <div class="filter-group">
          <label>Status</label>
          <select class="form-control" name="status">
            <option value="">All</option>
            <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $status_filter == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
      </div>
      
      <div class="col-md-2">
        <div class="filter-group">
          <label>Min Rating</label>
          <select class="form-control" name="min_rating">
            <option value="">All</option>
            <option value="4" <?php echo $rating_filter == '4' ? 'selected' : ''; ?>>4+ Stars</option>
            <option value="3" <?php echo $rating_filter == '3' ? 'selected' : ''; ?>>3+ Stars</option>
            <option value="2" <?php echo $rating_filter == '2' ? 'selected' : ''; ?>>2+ Stars</option>
            <option value="1" <?php echo $rating_filter == '1' ? 'selected' : ''; ?>>1+ Stars</option>
          </select>
        </div>
      </div>
      
      <div class="col-md-2">
        <div class="filter-group">
          <label>Sort By</label>
          <select class="form-control" name="sort">
            <option value="name" <?php echo $sort_by == 'name' ? 'selected' : ''; ?>>Name</option>
            <option value="rating" <?php echo $sort_by == 'rating' ? 'selected' : ''; ?>>Rating</option>
            <option value="created_at" <?php echo $sort_by == 'created_at' ? 'selected' : ''; ?>>Date Added</option>
            <option value="products_count" <?php echo $sort_by == 'products_count' ? 'selected' : ''; ?>>Products</option>
          </select>
        </div>
      </div>
      
      <div class="col-md-2">
        <div class="filter-group">
          <label>Order</label>
          <select class="form-control" name="order">
            <option value="ASC" <?php echo $sort_order == 'ASC' ? 'selected' : ''; ?>>Ascending</option>
            <option value="DESC" <?php echo $sort_order == 'DESC' ? 'selected' : ''; ?>>Descending</option>
          </select>
        </div>
      </div>
    </div>
    
    <div class="row">
      <div class="col-md-12">
        <button type="submit" class="btn btn-primary">
          <i class="glyphicon glyphicon-search"></i> Apply Filters
        </button>
        <a href="vendors.php" class="btn btn-default">Reset</a>
      </div>
    </div>
  </form>
</div>

<!-- Vendors Table -->
<div class="vendor-table">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th class="sortable" onclick="sortTable('name')">
          Vendor Name
          <span class="sort-icon"><?php echo $sort_by == 'name' ? ($sort_order == 'ASC' ? '▲' : '▼') : ''; ?></span>
        </th>
        <th>Contact Person</th>
        <th>Phone / Email</th>
        <th>Address</th>
        <th class="sortable" onclick="sortTable('products_count')">
          Products
          <span class="sort-icon"><?php echo $sort_by == 'products_count' ? ($sort_order == 'ASC' ? '▲' : '▼') : ''; ?></span>
        </th>
        <th class="sortable" onclick="sortTable('rating')">
          Rating
          <span class="sort-icon"><?php echo $sort_by == 'rating' ? ($sort_order == 'ASC' ? '▲' : '▼') : ''; ?></span>
        </th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($vendors) > 0): ?>
        <?php foreach ($vendors as $vendor): ?>
          <?php
            $rating = (float)($vendor['rating'] ?? $vendor['calculated_rating'] ?? 0);
            $products_count = (int)($vendor['products_count'] ?? 0);
          ?>
          <tr>
            <td><?php echo count_id(); ?></td>
            <td>
              <strong><?php echo htmlspecialchars($vendor['name']); ?></strong>
            </td>
            <td><?php echo htmlspecialchars($vendor['contact_person'] ?? 'N/A'); ?></td>
            <td>
              <div><i class="glyphicon glyphicon-phone"></i> <?php echo htmlspecialchars($vendor['phone'] ?? 'N/A'); ?></div>
              <div style="font-size: 11px; color: #718096;">
                <i class="glyphicon glyphicon-envelope"></i> <?php echo htmlspecialchars($vendor['email'] ?? 'N/A'); ?>
              </div>
            </td>
            <td style="max-width: 200px; font-size: 12px;">
              <?php echo htmlspecialchars(substr($vendor['address'] ?? 'N/A', 0, 50)); ?>
              <?php if (strlen($vendor['address'] ?? '') > 50) echo '...'; ?>
            </td>
            <td class="text-center">
              <span class="badge" style="background: #4299e1; color: white;">
                <?php echo $products_count; ?>
              </span>
            </td>
            <td>
              <?php if ($rating > 0): ?>
                <div>
                  <?php 
                    $full_stars = floor($rating);
                    $half_star = ($rating - $full_stars) >= 0.5;
                    for ($i = 0; $i < $full_stars; $i++) {
                      echo '<span class="rating-stars">★</span>';
                    }
                    if ($half_star) {
                      echo '<span class="rating-stars">☆</span>';
                    }
                  ?>
                  <span class="rating-value"><?php echo number_format($rating, 1); ?></span>
                </div>
              <?php else: ?>
                <span style="color: #a0aec0;">No rating</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if (($vendor['status'] ?? 'active') == 'active'): ?>
                <span class="status-badge status-active">Active</span>
              <?php else: ?>
                <span class="status-badge status-inactive">Inactive</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="action-buttons">
                <a href="view_vendor.php?id=<?php echo (int)$vendor['id']; ?>" 
                   class="btn-action btn-view" title="View Details">
                  <i class="glyphicon glyphicon-eye-open"></i>
                </a>
                <a href="edit_vendor.php?id=<?php echo (int)$vendor['id']; ?>" 
                   class="btn-action btn-edit" title="Edit">
                  <i class="glyphicon glyphicon-edit"></i>
                </a>
                <a href="delete_vendor.php?id=<?php echo (int)$vendor['id']; ?>" 
                   class="btn-action btn-delete" 
                   onclick="return confirm('Are you sure you want to delete this vendor?');" 
                   title="Delete">
                  <i class="glyphicon glyphicon-trash"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="9" class="text-center" style="padding: 40px;">
            <i class="glyphicon glyphicon-inbox" style="font-size: 48px; color: #cbd5e0; margin-bottom: 15px;"></i>
            <div style="color: #718096; font-size: 16px;">No vendors found</div>
            <a href="add_vendor.php" class="btn btn-primary" style="margin-top: 15px;">
              <i class="glyphicon glyphicon-plus"></i> Add Your First Vendor
            </a>
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script>
function sortTable(column) {
  const url = new URL(window.location.href);
  const currentSort = url.searchParams.get('sort');
  const currentOrder = url.searchParams.get('order');
  
  if (currentSort === column) {
    // Toggle order
    url.searchParams.set('order', currentOrder === 'ASC' ? 'DESC' : 'ASC');
  } else {
    url.searchParams.set('sort', column);
    url.searchParams.set('order', 'ASC');
  }
  
  window.location.href = url.toString();
}
</script>

<?php include_once('layouts/footer.php'); ?>
