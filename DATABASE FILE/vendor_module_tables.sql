-- Enhanced Vendor Details Module Database Tables
-- Run this SQL file to create/update the necessary tables

-- Update existing vendors table with new fields
ALTER TABLE `vendors` 
ADD COLUMN IF NOT EXISTS `contact_person` VARCHAR(255) DEFAULT NULL AFTER `name`,
ADD COLUMN IF NOT EXISTS `phone` VARCHAR(50) DEFAULT NULL AFTER `contact_person`,
ADD COLUMN IF NOT EXISTS `email` VARCHAR(255) DEFAULT NULL AFTER `phone`,
ADD COLUMN IF NOT EXISTS `payment_terms` TEXT DEFAULT NULL AFTER `address`,
ADD COLUMN IF NOT EXISTS `rating` DECIMAL(3,2) DEFAULT 0.00 AFTER `payment_terms`,
ADD COLUMN IF NOT EXISTS `notes` TEXT DEFAULT NULL AFTER `rating`,
ADD COLUMN IF NOT EXISTS `status` ENUM('active','inactive') DEFAULT 'active' AFTER `notes`,
ADD COLUMN IF NOT EXISTS `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP AFTER `status`,
ADD COLUMN IF NOT EXISTS `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Rename contact to phone if it exists and phone doesn't
-- This handles migration from old structure
UPDATE `vendors` SET `phone` = `contact` WHERE `phone` IS NULL AND `contact` IS NOT NULL;

-- Table for vendor-product relationships (many-to-many)
CREATE TABLE IF NOT EXISTS `vendor_products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `product_id` int(11) unsigned NOT NULL,
  `supply_price` decimal(25,2) DEFAULT NULL,
  `is_primary_supplier` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vendor_product_unique` (`vendor_id`, `product_id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `FK_vendor_products_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_vendor_products_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for vendor delivery performance history
CREATE TABLE IF NOT EXISTS `vendor_delivery_history` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL,
  `expected_delivery_date` date DEFAULT NULL,
  `actual_delivery_date` date DEFAULT NULL,
  `product_id` int(11) unsigned DEFAULT NULL,
  `quantity_ordered` int(11) DEFAULT NULL,
  `quantity_received` int(11) DEFAULT NULL,
  `on_time` tinyint(1) DEFAULT 1,
  `quality_rating` int(1) DEFAULT 5 COMMENT '1-5 rating',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `product_id` (`product_id`),
  KEY `order_date` (`order_date`),
  CONSTRAINT `FK_delivery_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_delivery_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for vendor ratings (detailed rating system)
CREATE TABLE IF NOT EXISTS `vendor_ratings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `rated_by` int(11) unsigned DEFAULT NULL COMMENT 'User ID who rated',
  `overall_rating` decimal(3,2) DEFAULT 0.00 COMMENT '1.00 to 5.00',
  `price_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `quality_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `delivery_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `service_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `communication_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `comments` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `rated_by` (`rated_by`),
  CONSTRAINT `FK_rating_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_rating_user` FOREIGN KEY (`rated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add vendor_id to products table (optional - for primary vendor)
ALTER TABLE `products` 
ADD COLUMN IF NOT EXISTS `vendor_id` int(11) DEFAULT NULL AFTER `categorie_id`,
ADD KEY IF NOT EXISTS `vendor_id` (`vendor_id`);

-- Create index for better search performance
ALTER TABLE `vendors` 
ADD INDEX IF NOT EXISTS `idx_name` (`name`),
ADD INDEX IF NOT EXISTS `idx_status` (`status`),
ADD INDEX IF NOT EXISTS `idx_rating` (`rating`);
