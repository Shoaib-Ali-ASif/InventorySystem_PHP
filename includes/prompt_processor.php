<?php
/**
 * Natural Language Prompt Processor
 * Processes natural language queries and returns structured results
 */

require_once(__DIR__ . '/load.php');

class PromptProcessor {
    private $db;
    
    public function __construct() {
        global $db;
        $this->db = $db;
    }
    
    /**
     * Main processing function
     */
    public function process($query) {
        $query = strtolower(trim($query));
        
        // Detect query type and process
        if ($this->isStockQuery($query)) {
            return $this->handleStockQuery($query);
        } elseif ($this->isSalesQuery($query)) {
            return $this->handleSalesQuery($query);
        } elseif ($this->isVendorQuery($query)) {
            return $this->handleVendorQuery($query);
        } elseif ($this->isOrderQuery($query)) {
            return $this->handleOrderQuery($query);
        } elseif ($this->isReorderQuery($query)) {
            return $this->handleReorderQuery($query);
        } elseif ($this->isProductQuery($query)) {
            return $this->handleProductQuery($query);
        } elseif ($this->isCommand($query)) {
            return $this->handleCommand($query);
        } else {
            return $this->handleGeneralQuery($query);
        }
    }
    
    /**
     * Check if query is about stock/inventory
     */
    private function isStockQuery($query) {
        $keywords = ['stock', 'inventory', 'quantity', 'low stock', 'out of stock', 'available', 'items'];
        return $this->containsKeywords($query, $keywords);
    }
    
    /**
     * Check if query is about sales
     */
    private function isSalesQuery($query) {
        $keywords = ['sales', 'sold', 'revenue', 'profit', 'sales report', 'sales from', 'last week', 'today sales'];
        return $this->containsKeywords($query, $keywords);
    }
    
    /**
     * Check if query is about vendors
     */
    private function isVendorQuery($query) {
        $keywords = ['vendor', 'supplier', 'supplied by', 'vendor x'];
        return $this->containsKeywords($query, $keywords);
    }
    
    /**
     * Check if query is about orders
     */
    private function isOrderQuery($query) {
        $keywords = ['order', 'orders', 'pending orders', 'completed orders'];
        return $this->containsKeywords($query, $keywords);
    }
    
    /**
     * Check if query is about reordering
     */
    private function isReorderQuery($query) {
        $keywords = ['reorder', 'should i reorder', 'what to reorder', 'purchase order'];
        return $this->containsKeywords($query, $keywords);
    }
    
    /**
     * Check if query is about products
     */
    private function isProductQuery($query) {
        $keywords = ['product', 'products', 'item', 'items', 'list products', 'all products'];
        return $this->containsKeywords($query, $keywords);
    }
    
    /**
     * Check if query is a command
     */
    private function isCommand($query) {
        $keywords = ['create', 'generate', 'make', 'add', 'show', 'display', 'list'];
        return $this->containsKeywords($query, $keywords);
    }
    
    /**
     * Check if string contains any keywords
     */
    private function containsKeywords($text, $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($text, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Handle stock-related queries
     */
    private function handleStockQuery($query) {
        $lowStockThreshold = 10; // Default threshold
        
        // Extract threshold if mentioned
        if (preg_match('/(\d+)\s*(?:or\s*)?(?:below|under|less)/i', $query, $matches)) {
            $lowStockThreshold = (int)$matches[1];
        }
        
        $sql = "SELECT p.id, p.name, p.quantity, c.name as category,
                CASE 
                    WHEN p.quantity = 0 THEN 'Out of Stock'
                    WHEN p.quantity <= {$lowStockThreshold} THEN 'Low Stock'
                    ELSE 'In Stock'
                END as status
                FROM products p
                LEFT JOIN categories c ON p.categorie_id = c.id
                WHERE p.quantity <= {$lowStockThreshold}
                ORDER BY p.quantity ASC, p.name ASC
                LIMIT 50";
        
        $result = $this->db->query($sql);
        $products = [];
        
        while ($row = $this->db->fetch_assoc($result)) {
            $products[] = [
                'Product' => $row['name'],
                'Category' => $row['category'] ?? 'N/A',
                'Quantity' => $row['quantity'],
                'Status' => $row['status']
            ];
        }
        
        $count = count($products);
        $response = "Found {$count} product(s) with low stock (≤{$lowStockThreshold}):";
        
        if ($count == 0) {
            $response = "Great! All products have sufficient stock levels.";
        }
        
        return [
            'response' => $response,
            'data' => $products,
            'suggestions' => [
                'What should I reorder today?',
                'Show all products',
                'Generate purchase order for low stock items'
            ]
        ];
    }
    
    /**
     * Handle sales-related queries
     */
    private function handleSalesQuery($query) {
        $dateFilter = '';
        $dateLabel = '';
        
        // Detect time period
        if (strpos($query, 'today') !== false) {
            $dateFilter = "DATE(s.date) = CURDATE()";
            $dateLabel = 'today';
        } elseif (strpos($query, 'yesterday') !== false) {
            $dateFilter = "DATE(s.date) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
            $dateLabel = 'yesterday';
        } elseif (strpos($query, 'last week') !== false || strpos($query, 'past week') !== false) {
            $dateFilter = "s.date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            $dateLabel = 'last week';
        } elseif (strpos($query, 'last month') !== false) {
            $dateFilter = "s.date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            $dateLabel = 'last month';
        } else {
            $dateFilter = "s.date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            $dateLabel = 'last 7 days';
        }
        
        // Get sales summary
        $sql = "SELECT 
                    COUNT(DISTINCT s.id) as total_sales,
                    SUM(s.qty) as total_quantity,
                    SUM(s.price * s.qty) as total_revenue,
                    SUM((s.price - p.buy_price) * s.qty) as total_profit
                FROM sales s
                LEFT JOIN products p ON s.product_id = p.id
                WHERE {$dateFilter}";
        
        $result = $this->db->query($sql);
        $summary = $this->db->fetch_assoc($result);
        
        // Get top products
        $sql2 = "SELECT 
                    p.name as product,
                    SUM(s.qty) as quantity_sold,
                    SUM(s.price * s.qty) as revenue
                FROM sales s
                LEFT JOIN products p ON s.product_id = p.id
                WHERE {$dateFilter}
                GROUP BY s.product_id, p.name
                ORDER BY revenue DESC
                LIMIT 10";
        
        $result2 = $this->db->query($sql2);
        $topProducts = [];
        
        while ($row = $this->db->fetch_assoc($result2)) {
            $topProducts[] = [
                'Product' => $row['product'],
                'Quantity Sold' => $row['quantity_sold'],
                'Revenue' => '$' . number_format($row['revenue'], 2)
            ];
        }
        
        $response = "Sales Report for {$dateLabel}:\n\n";
        $response .= "• Total Sales: " . ($summary['total_sales'] ?? 0) . "\n";
        $response .= "• Total Quantity Sold: " . ($summary['total_quantity'] ?? 0) . "\n";
        $response .= "• Total Revenue: $" . number_format($summary['total_revenue'] ?? 0, 2) . "\n";
        $response .= "• Total Profit: $" . number_format($summary['total_profit'] ?? 0, 2);
        
        return [
            'response' => $response,
            'data' => $topProducts,
            'suggestions' => [
                'Show sales from last month',
                'Which products are low in stock?',
                'Show top selling products'
            ]
        ];
    }
    
    /**
     * Handle vendor-related queries
     */
    private function handleVendorQuery($query) {
        // Extract vendor name if mentioned
        $vendorName = null;
        if (preg_match('/vendor\s+([a-z]+)/i', $query, $matches)) {
            $vendorName = $matches[1];
        } elseif (preg_match('/supplied\s+by\s+(.+)/i', $query, $matches)) {
            $vendorName = trim($matches[1]);
        }
        
        if ($vendorName && $vendorName !== 'x') {
            // Get products from specific vendor
            $sql = "SELECT p.name as product, p.quantity as stock, v.name as vendor
                    FROM products p
                    LEFT JOIN vendors v ON p.vendor_id = v.id
                    WHERE LOWER(v.name) LIKE '%" . $this->db->escape($vendorName) . "%'
                    ORDER BY p.name ASC";
            
            $result = $this->db->query($sql);
            $products = [];
            
            while ($row = $this->db->fetch_assoc($result)) {
                $products[] = [
                    'Product' => $row['product'],
                    'Vendor' => $row['vendor'],
                    'Stock' => $row['stock']
                ];
            }
            
            $response = "Products supplied by vendor matching '{$vendorName}':";
            return [
                'response' => $response,
                'data' => $products
            ];
        } else {
            // List all vendors
            $sql = "SELECT v.name, v.contact_person, v.phone, v.email,
                    (SELECT COUNT(*) FROM vendor_products WHERE vendor_id = v.id) as products_count,
                    v.rating
                    FROM vendors v
                    WHERE v.status = 'active'
                    ORDER BY v.name ASC";
            
            $result = $this->db->query($sql);
            $vendors = [];
            
            while ($row = $this->db->fetch_assoc($result)) {
                $vendors[] = [
                    'Vendor' => $row['name'],
                    'Contact' => $row['contact_person'],
                    'Phone' => $row['phone'],
                    'Products' => $row['products_count'],
                    'Rating' => $row['rating'] ? number_format($row['rating'], 1) . ' ⭐' : 'N/A'
                ];
            }
            
            $response = "Active Vendors (" . count($vendors) . "):";
            return [
                'response' => $response,
                'data' => $vendors,
                'suggestions' => [
                    'List all products',
                    'What should I reorder today?'
                ]
            ];
        }
    }
    
    /**
     * Handle order-related queries
     */
    private function handleOrderQuery($query) {
        $orderType = 'all';
        
        if (strpos($query, 'pending') !== false) {
            $orderType = 'pending';
        } elseif (strpos($query, 'completed') !== false) {
            $orderType = 'completed';
        }
        
        if ($orderType === 'pending') {
            $sql = "SELECT o.id, o.quantity, o.total_price, o.order_date, o.status,
                    p.name as product, o.customer_name
                    FROM orders o
                    LEFT JOIN products p ON o.product_id = p.id
                    WHERE LOWER(o.status) = 'pending'
                    ORDER BY o.order_date DESC
                    LIMIT 50";
        } elseif ($orderType === 'completed') {
            $sql = "SELECT o.id, o.quantity, o.total_price, o.order_date, o.status,
                    p.name as product, o.customer_name
                    FROM orders o
                    LEFT JOIN products p ON o.product_id = p.id
                    WHERE LOWER(o.status) = 'completed'
                    ORDER BY o.order_date DESC
                    LIMIT 50";
        } else {
            $sql = "SELECT o.id, o.quantity, o.total_price, o.order_date, o.status,
                    p.name as product, o.customer_name
                    FROM orders o
                    LEFT JOIN products p ON o.product_id = p.id
                    ORDER BY o.order_date DESC
                    LIMIT 50";
        }
        
        $result = $this->db->query($sql);
        $orders = [];
        
        while ($row = $this->db->fetch_assoc($result)) {
            $orders[] = [
                'ID' => $row['id'],
                'Product' => $row['product'] ?? 'N/A',
                'Customer' => $row['customer_name'] ?? 'N/A',
                'Quantity' => $row['quantity'],
                'Total' => '$' . number_format($row['total_price'], 2),
                'Date' => date('M d, Y', strtotime($row['order_date'])),
                'Status' => ucfirst($row['status'])
            ];
        }
        
        $response = ucfirst($orderType) . " Orders (" . count($orders) . "):";
        return [
            'response' => $response,
            'data' => $orders
        ];
    }
    
    /**
     * Handle reorder suggestions
     */
    private function handleReorderQuery($query) {
        require_once(__DIR__ . '/prompt_suggestions.php');
        $suggestions = new PromptSuggestions($this->db);
        return $suggestions->getReorderSuggestions();
    }
    
    /**
     * Handle product queries
     */
    private function handleProductQuery($query) {
        $limit = 50;
        
        // Extract limit if mentioned
        if (preg_match('/(\d+)\s*products?/i', $query, $matches)) {
            $limit = (int)$matches[1];
        }
        
        if (strpos($query, 'top') !== false || strpos($query, 'best') !== false) {
            // Top selling products
            $sql = "SELECT p.name, p.quantity, c.name as category,
                    COALESCE(SUM(s.qty), 0) as total_sold
                    FROM products p
                    LEFT JOIN categories c ON p.categorie_id = c.id
                    LEFT JOIN sales s ON p.id = s.product_id
                    GROUP BY p.id, p.name, p.quantity, c.name
                    ORDER BY total_sold DESC, p.name ASC
                    LIMIT {$limit}";
        } else {
            // All products
            $sql = "SELECT p.name, p.quantity, p.buy_price, p.sale_price, c.name as category
                    FROM products p
                    LEFT JOIN categories c ON p.categorie_id = c.id
                    ORDER BY p.name ASC
                    LIMIT {$limit}";
        }
        
        $result = $this->db->query($sql);
        $products = [];
        
        while ($row = $this->db->fetch_assoc($result)) {
            if (isset($row['total_sold'])) {
                $products[] = [
                    'Product' => $row['name'],
                    'Category' => $row['category'] ?? 'N/A',
                    'Stock' => $row['quantity'],
                    'Total Sold' => $row['total_sold']
                ];
            } else {
                $products[] = [
                    'Product' => $row['name'],
                    'Category' => $row['category'] ?? 'N/A',
                    'Stock' => $row['quantity'],
                    'Buy Price' => '$' . number_format($row['buy_price'], 2),
                    'Sale Price' => '$' . number_format($row['sale_price'], 2)
                ];
            }
        }
        
        $response = "Products (" . count($products) . "):";
        return [
            'response' => $response,
            'data' => $products,
            'suggestions' => [
                'Which products are low in stock?',
                'Show top selling products',
                'What should I reorder today?'
            ]
        ];
    }
    
    /**
     * Handle commands
     */
    private function handleCommand($query) {
        if (strpos($query, 'create') !== false && strpos($query, 'purchase order') !== false) {
            return [
                'response' => 'To create a purchase order, I can help you identify items that need reordering. Would you like me to generate a purchase order for low stock items?',
                'actions' => [
                    ['label' => 'Generate PO for Low Stock', 'onclick' => "window.location.href='add_purchase_order.php?auto=low_stock'"]
                ]
            ];
        } elseif (strpos($query, 'generate') !== false && strpos($query, 'invoice') !== false) {
            return [
                'response' => 'To generate an invoice, please select an order from the orders page. I can show you pending orders that need invoicing.',
                'actions' => [
                    ['label' => 'View Pending Orders', 'onclick' => "window.location.href='pending_orders.php'"]
                ]
            ];
        } else {
            return [
                'response' => 'I understand you want to perform an action. Could you be more specific? For example: "Create purchase order" or "Generate invoice".',
                'suggestions' => [
                    'Create purchase order',
                    'Generate invoice',
                    'Show pending orders'
                ]
            ];
        }
    }
    
    /**
     * Handle general/unrecognized queries
     */
    private function handleGeneralQuery($query) {
        return [
            'response' => "I'm not sure I understand that query. Try asking about:\n\n• Stock levels: 'Which products are low in stock?'\n• Sales: 'Show sales from last week'\n• Vendors: 'List all vendors'\n• Products: 'Show all products'\n• Reordering: 'What should I reorder today?'",
            'suggestions' => [
                'Which products are low in stock?',
                'Show all sales from last week',
                'List all vendors',
                'What should I reorder today?'
            ]
        ];
    }
}
