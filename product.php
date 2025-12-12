<?php
$page_title = 'All Product';
require_once('includes/load.php');
// Check what level user has permission to view this page
page_require_level(3);
$search = $_GET['name'] ?? '';

if ($search !== '') {
  $products = find_products_by_name($search); // New filtered query
} else {
  $products = join_product_table(); // All products
}

?>
<?php include_once('layouts/header.php'); ?>

<style>
  .page-header-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
  }
  
  .page-header-modern h1 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 1rem;
  }
  
  .page-header-modern h1 i {
    font-size: 2.5rem;
  }
  
  .modern-search-container {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }
  
  .search-form-modern {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
  }
  
  .search-input-wrapper {
    position: relative;
    flex: 1;
    min-width: 300px;
  }
  
  .search-input-modern {
    width: 100%;
    padding: 0.875rem 3rem 0.875rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 50px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
  }
  
  .search-input-modern:focus {
    outline: none;
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
  }
  
  .voice-search-btn {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
  }
  
  .voice-search-btn:hover {
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
  }
  
  .voice-search-btn.recording {
    background: linear-gradient(135deg, #f56565, #e53e3e);
    animation: pulse 1.5s infinite;
  }
  
  @keyframes pulse {
    0%, 100% { transform: translateY(-50%) scale(1); }
    50% { transform: translateY(-50%) scale(1.1); }
  }
  
  .search-btn-modern {
    padding: 0.875rem 2rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .search-btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
  }
  
  .voice-status {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .voice-status.listening {
    background: #48bb78;
    color: white;
  }
  
  .voice-status.success {
    background: #4299e1;
    color: white;
  }
  
  .voice-status.error {
    background: #f56565;
    color: white;
  }
  
  .add-btn-modern {
    padding: 0.875rem 2rem;
    background: linear-gradient(135deg, #48bb78, #38a169);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(72, 187, 120, 0.3);
  }
  
  .add-btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(72, 187, 120, 0.4);
    color: white;
    text-decoration: none;
  }
  
  .panel-modern {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow: hidden;
    margin-bottom: 2rem;
  }
  
  .panel-heading-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  .panel-heading-modern h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }
  
  .panel-body-modern {
    padding: 2rem;
  }
  
  .table-container {
    overflow-x: auto;
    border-radius: 12px;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!-- Modern Page Header -->
<div class="page-header-modern">
  <h1>
    <i class="fa fa-box"></i>
    <span>Product Management</span>
  </h1>
  <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Manage your inventory products efficiently</p>
</div>

<!-- Modern Search Container -->
<div class="modern-search-container">
  <form method="GET" class="search-form-modern">
    <div class="search-input-wrapper">
      <input type="text" 
             name="name" 
             id="voiceSearch" 
             class="search-input-modern" 
             placeholder="Search by Product Name..."
             value="<?php echo htmlspecialchars($_GET['name'] ?? ''); ?>">
      
      <button type="button" 
              id="micBtn" 
              class="voice-search-btn"
              title="Voice Search">
        <i class="fa fa-microphone"></i>
      </button>
    </div>
    
    <button type="submit" class="search-btn-modern">
      <i class="fa fa-search"></i>
      <span>Search</span>
    </button>
    
    <span id="voiceStatus" class="voice-status" style="display: none;"></span>
  </form>
</div>

<!-- Products Table -->
<div class="panel-modern">
  <div class="panel-heading-modern">
    <h2>
      <i class="fa fa-list"></i>
      <span>All Products</span>
    </h2>
    <a href="add_product.php" class="add-btn-modern">
      <i class="fa fa-plus"></i>
      <span>Add New Product</span>
    </a>
  </div>
  
  <div class="panel-body-modern">
    <div class="table-container">



        <table class="table table-bordered">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th>Photo</th>
              <th>Product Title</th>
              <th class="text-center" style="width: 10%;">Categories</th>
              <th class="text-center" style="width: 10%;">In-Stock</th>
              <th class="text-center" style="width: 10%;">Buying Price</th>
              <th class="text-center" style="width: 10%;">Selling Price</th>
              <th class="text-center" style="width: 10%;">Expiry</th>
              <th class="text-center" style="width: 10%;">Product Added</th>
              <th class="text-center" style="width: 100px;">Actions</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($products as $product): ?>
              <?php
              // Initialize $days_left in case expiry date is missing or invalid
              $days_left = null;
              $expiry_class = '';
              $expiry = $product['expiry_date'] ?? null;
              $today = date('Y-m-d');

              if ($expiry !== null && $expiry !== '' && $expiry !== '0000-00-00') {
                $days_left = (strtotime($expiry) - strtotime($today)) / 86400;

                if ($days_left < 0) {
                  $expiry_class = 'expired-row';  // Expired
                } elseif ($days_left <= 30) {
                  $expiry_class = 'expiring-row'; // Expiring soon
                }
              }
              ?>

              <tr class="<?php
              echo ($product['quantity'] <= 10 ? 'low-stock ' : '') . $expiry_class;
              ?>">

                <td class="text-center"><?php echo count_id(); ?></td>

                <td>
                  <?php if ((int) $product['media_id'] === 0): ?>
                    <img class="img-avatar img-circle" src="uploads/products/no_image.png" alt="">
                  <?php else: ?>
                    <img class="img-avatar img-circle" src="uploads/products/<?php echo $product['image']; ?>" alt="">
                  <?php endif; ?>
                </td>

                <td><?php echo remove_junk($product['name']); ?></td>
                <td class="text-center"><?php echo remove_junk($product['categorie']); ?></td>

                <td class="text-center">
                  <?php echo remove_junk($product['quantity']); ?>
                  <?php if ($product['quantity'] <= 10): ?>
                    <span class="label label-danger" style="margin-left:5px;">Low</span>
                  <?php endif; ?>
                </td>

                <td class="text-center"><?php echo remove_junk($product['buy_price']); ?></td>
                <td class="text-center"><?php echo remove_junk($product['sale_price']); ?></td>

                <td class="text-center">
                  <?php if (!$expiry || $expiry === '0000-00-00'): ?>
                    <span class="text-muted">No Expiry</span>
                  <?php else: ?>
                    <?php if ($days_left < 0): ?>
                      <span class="label label-danger">Expired</span><br>
                      <?php echo read_date($expiry); ?>
                    <?php elseif ($days_left <= 30): ?>
                      <span class="label label-warning">Expiring Soon</span><br>
                      <?php echo read_date($expiry); ?>
                    <?php else: ?>
                      <?php echo read_date($expiry); ?>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>

                <td class="text-center"><?php echo read_date($product['date']); ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <a href="edit_product.php?id=<?php echo (int) $product['id']; ?>" class="btn btn-info btn-xs"
                      title="Edit">
                      <span class="glyphicon glyphicon-edit"></span>
                    </a>
                    <a href="delete_product.php?id=<?php echo (int) $product['id']; ?>" class="btn btn-danger btn-xs"
                      title="Delete">
                      <span class="glyphicon glyphicon-trash"></span>
                    </a>
                  </div>
                </td>

              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
    </div>
  </div>
</div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("voiceSearch");
    const micBtn = document.getElementById("micBtn");
    const voiceStatus = document.getElementById("voiceStatus");

    // Auto-reload when search is cleared
    searchInput.addEventListener("input", function () {
      if (this.value.trim() === "") {
        window.location.href = "product.php";
      }
    });

    // Voice Search
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (!SpeechRecognition) {
      micBtn.style.display = "none";
      return;
    }

    const recognition = new SpeechRecognition();
    recognition.lang = "en-US";
    recognition.continuous = false;
    recognition.interimResults = false;

    micBtn.addEventListener("click", () => {
      try {
        recognition.start();
        micBtn.classList.add("recording");
        voiceStatus.style.display = "inline-flex";
        voiceStatus.className = "voice-status listening";
        voiceStatus.innerHTML = '<i class="fa fa-microphone"></i> Listening...';
      } catch (e) {
        console.error("Start error:", e);
        voiceStatus.style.display = "inline-flex";
        voiceStatus.className = "voice-status error";
        voiceStatus.innerHTML = '<i class="fa fa-exclamation-circle"></i> Cannot access microphone';
      }
    });

    recognition.onresult = (event) => {
      const text = event.results[0][0].transcript;
      searchInput.value = text;
      micBtn.classList.remove("recording");
      voiceStatus.className = "voice-status success";
      voiceStatus.innerHTML = '<i class="fa fa-check-circle"></i> Recognized: ' + text;
      setTimeout(() => {
        voiceStatus.style.display = "none";
      }, 2000);
    };

    recognition.onerror = (event) => {
      console.error("Voice Error:", event.error);
      micBtn.classList.remove("recording");
      voiceStatus.style.display = "inline-flex";
      voiceStatus.className = "voice-status error";
      voiceStatus.innerHTML = '<i class="fa fa-exclamation-circle"></i> Error: ' + event.error;
      setTimeout(() => {
        voiceStatus.style.display = "none";
      }, 3000);
    };

    recognition.onend = () => {
      micBtn.classList.remove("recording");
    };
  });
</script>

<?php include_once('layouts/footer.php'); ?>