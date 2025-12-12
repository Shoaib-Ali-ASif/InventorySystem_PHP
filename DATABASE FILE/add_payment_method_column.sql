-- Add payment_method column to orders table
-- Run this SQL to add payment method support to orders

ALTER TABLE `orders` 
ADD COLUMN `payment_method` VARCHAR(50) DEFAULT 'cash_on_delivery' 
AFTER `customer_address`;

-- Update existing orders to have default payment method
UPDATE `orders` 
SET `payment_method` = 'cash_on_delivery' 
WHERE `payment_method` IS NULL;
