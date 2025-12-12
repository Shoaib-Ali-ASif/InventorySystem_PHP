# Order Audit Logs Documentation

## Overview
The Inventory Management System now includes comprehensive audit logging for all order-related activities. Every order action is tracked with detailed information about who performed the action and when.

## Audit Log Events

### 1. Order Creation (`order_created`)
**Location:** `shop/place_order.php`

**Triggered When:**
- Customer places an order through the shop
- Order is created with "Pending" status

**Logged Information:**
- User ID (0 if customer/guest, actual user ID if logged-in admin)
- Action: `order_created`
- Entity Type: `order`
- Entity ID: Order ID
- Details (JSON):
  - `product_id`: Product ID
  - `product_name`: Product name
  - `quantity`: Order quantity
  - `total_price`: Order total price
  - `customer_name`: Customer name
  - `customer_phone`: Customer phone
  - `customer_address`: Customer address
  - `order_source`: `'customer_shop'` or `'admin_user'`

**Example:**
```json
{
  "product_id": 45,
  "product_name": "PC",
  "quantity": 2,
  "total_price": 240.00,
  "customer_name": "John Doe",
  "customer_phone": "1234567890",
  "customer_address": "123 Main St",
  "order_source": "customer_shop"
}
```

### 2. Order Completion (`order_completed`)
**Location:** `includes/order_processor.php`

**Triggered When:**
- Admin marks an order as "Completed"
- Order processing automation runs

**Logged Information:**
- User ID: ID of admin who completed the order
- Action: `order_completed`
- Entity Type: `order`
- Entity ID: Order ID
- Details (JSON):
  - `order_id`: Order ID
  - `sale_id`: Generated sale record ID
  - `invoice_id`: Generated invoice ID
  - `invoice_number`: Invoice number
  - `product_id`: Product ID
  - `product_name`: Product name
  - `quantity`: Quantity sold
  - `total_price`: Total price
  - `completed_by_user`: Name of user who completed
  - `completed_by_username`: Username of user who completed

**Example:**
```json
{
  "order_id": 12,
  "sale_id": 45,
  "invoice_id": 23,
  "invoice_number": "INV-1733142345",
  "product_id": 45,
  "product_name": "PC",
  "quantity": 2,
  "total_price": 240.00,
  "completed_by_user": "Admin User",
  "completed_by_username": "admin"
}
```

## User Tracking

### Logged-In Users
When an admin user is logged in and performs order actions:
- User ID is recorded
- User name and username are included in audit details
- Full accountability for all actions

### Guest/Customer Orders
When orders are placed through the shop by customers:
- User ID is set to `0` (system/guest)
- Order source is marked as `'customer_shop'`
- Customer information is logged in details

### System Automation
When order completion is automated:
- If no user is logged in, user ID is `0`
- Details include `'completed_by': 'system_automation'`

## Viewing Audit Logs

### Access Audit Logs
1. Navigate to **Audit Log** in the admin menu
2. Filter by:
   - Action type (`order_created`, `order_completed`)
   - Entity type (`order`)
   - User ID
   - Date range

### Audit Log Details
Each audit log entry contains:
- **Timestamp**: When the action occurred
- **User**: Who performed the action
- **Action**: What action was performed
- **Entity**: What entity was affected
- **Details**: Full JSON details of the action
- **IP Address**: IP address of the user

## Benefits

### Accountability
- Track who created each order
- Track who completed each order
- Full audit trail for compliance

### Security
- Monitor order activities
- Detect unauthorized actions
- Track system changes

### Reporting
- Generate reports on order activities
- Analyze order processing patterns
- Track user productivity

### Compliance
- Meet audit requirements
- Maintain detailed records
- Support investigations

## Database Structure

Audit logs are stored in the `audit_log` table with the following structure:
- `id`: Unique audit log ID
- `user_id`: User who performed the action
- `action`: Action type (e.g., `order_created`, `order_completed`)
- `entity_type`: Entity type (e.g., `order`)
- `entity_id`: Entity ID (order ID)
- `details`: JSON string with detailed information
- `ip_address`: IP address of the user
- `created_at`: Timestamp of the action

## Best Practices

1. **Regular Review**: Review audit logs regularly for security
2. **Retention Policy**: Maintain audit logs according to your retention policy
3. **Access Control**: Limit access to audit logs to authorized personnel
4. **Monitoring**: Set up alerts for suspicious activities
5. **Backup**: Include audit logs in regular backups

## Troubleshooting

### Audit Logs Not Appearing
- Check database connection
- Verify `audit_log` table exists
- Check user permissions
- Review error logs

### Missing User Information
- Verify user is logged in
- Check session management
- Review authentication system

### Incomplete Details
- Check JSON encoding
- Verify all required data is available
- Review order processing flow

## Future Enhancements

Potential improvements:
- Email notifications for critical order actions
- Real-time audit log dashboard
- Advanced filtering and search
- Export audit logs to CSV/PDF
- Automated audit log analysis
- Integration with external audit systems

---

**Version**: 1.0  
**Last Updated**: 2025  
**Status**: Production Ready
