<?php
/**
 * Smart Suggestions Engine
 * Provides intelligent suggestions based on inventory data
 */

require_once(__DIR__ . '/load.php');

class PromptSuggestions {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Get reorder suggestions based on stock levels and sales trends
     */
    public function getReorderSuggestions() {
        $lowStockThreshold = 10;
        $reorderQuantity = 50; // Default reorder quantity
        
        // Get products with low stock
        $sql = "SELECT p.id, p.name, p.quantity, p.buy_price, c.name as category,
                COALESCE(SUM(s.qty), 0) as total_sold_last_30_days,
                v.name as vendor
                FROM products p
                LEFT JOIN categories c ON p.categorie_id = c.id
                LEFT JOIN sales s ON p.id = s.product_id AND s.date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                LEFT JOIN vendors v ON p.vendor_id = v.id
                WHERE p.quantity <= {$lowStockThreshold}
                GROUP BY p.id, p.name, p.quantity, p.buy_price, c.name, v.name
                ORDER BY p.quantity ASC, total_sold_last_30_days DESC";
        
        $result = $this->db->query($sql);
        $suggestions = [];
        
        while ($row = $this->db->fetch_assoc($result)) {
            // Calculate suggested reorder quantity based on sales velocity
            $avgDailySales = $row['total_sold_last_30_days'] / 30;
            $daysUntilStockout = $row['quantity'] / max($avgDailySales, 0.1);
            $suggestedReorder = max(ceil($avgDailySales * 30), $reorderQuantity); // At least 30 days supply
            
            $suggestions[] = [
                'Product' => $row['name'],
                'Category' => $row['category'] ?? 'N/A',
                'Current Stock' => $row['quantity'],
                'Vendor' => $row['vendor'] ?? 'N/A',
                'Sales (30 days)' => $row['total_sold_last_30_days'],
                'Days Until Stockout' => round($daysUntilStockout, 1),
                'Suggested Reorder' => $suggestedReorder,
                'Est. Cost' => '$' . number_format($suggestedReorder * $row['buy_price'], 2)
            ];
        }
        
        $totalCost = array_sum(array_map(function($s) {
            return floatval(str_replace(['$', ','], '', $s['Est. Cost']));
        }, $suggestions));
        
        $response = "Reorder Suggestions:\n\n";
        $response .= "Found " . count($suggestions) . " product(s) that need reordering.\n";
        $response .= "Estimated total cost: $" . number_format($totalCost, 2);
        
        if (count($suggestions) == 0) {
            $response = "Great news! All products have sufficient stock levels. No immediate reordering needed.";
        }
        
        return [
            'response' => $response,
            'data' => $suggestions,
            'suggestions' => [
                'Which products are low in stock?',
                'Show all vendors',
                'Generate purchase order'
            ],
            'actions' => count($suggestions) > 0 ? [
                ['label' => 'Create Purchase Order', 'onclick' => "window.location.href='add_purchase_order.php?auto=low_stock'"]
            ] : null
        ];
    }
    
    /**
     * Get low stock alerts
     */
    public function getLowStockAlerts() {
        $threshold = 10;
        
        $sql = "SELECT p.name, p.quantity, c.name as category
                FROM products p
                LEFT JOIN categories c ON p.categorie_id = c.id
                WHERE p.quantity <= {$threshold}
                ORDER BY p.quantity ASC";
        
        $result = $this->db->query($sql);
        $alerts = [];
        
        while ($row = $this->db->fetch_assoc($result)) {
            $alerts[] = [
                'Product' => $row['name'],
                'Category' => $row['category'] ?? 'N/A',
                'Stock' => $row['quantity'],
                'Status' => $row['quantity'] == 0 ? 'Out of Stock' : 'Low Stock'
            ];
        }
        
        return $alerts;
    }
    
    /**
     * Get top selling products
     */
    public function getTopSellingProducts($limit = 10, $days = 30) {
        $sql = "SELECT p.name, c.name as category,
                SUM(s.qty) as total_sold,
                SUM(s.price * s.qty) as total_revenue
                FROM sales s
                LEFT JOIN products p ON s.product_id = p.id
                LEFT JOIN categories c ON p.categorie_id = c.id
                WHERE s.date >= DATE_SUB(CURDATE(), INTERVAL {$days} DAY)
                GROUP BY s.product_id, p.name, c.name
                ORDER BY total_sold DESC
                LIMIT {$limit}";
        
        $result = $this->db->query($sql);
        $products = [];
        
        while ($row = $this->db->fetch_assoc($result)) {
            $products[] = [
                'Product' => $row['name'],
                'Category' => $row['category'] ?? 'N/A',
                'Quantity Sold' => $row['total_sold'],
                'Revenue' => '$' . number_format($row['total_revenue'], 2)
            ];
        }
        
        return $products;
    }
    
    /**
     * Get vendor performance summary
     */
    public function getVendorPerformance() {
        require_once(__DIR__ . '/vendor_functions.php');
        
        $sql = "SELECT id, name FROM vendors WHERE status = 'active'";
        $result = $this->db->query($sql);
        $vendors = [];
        
        while ($row = $this->db->fetch_assoc($result)) {
            $performance = get_vendor_delivery_performance($row['id']);
            $rating = get_vendor_average_rating($row['id']);
            
            $vendors[] = [
                'Vendor' => $row['name'],
                'On-Time %' => $performance['on_time_percentage'] . '%',
                'Total Deliveries' => $performance['total_deliveries'],
                'Avg Quality' => number_format($performance['avg_quality_rating'], 1),
                'Rating' => $rating['average'] > 0 ? number_format($rating['average'], 1) . ' ⭐' : 'N/A'
            ];
        }
        
        return $vendors;
    }
}
