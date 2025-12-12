# Inventory Management System - Use Case Diagram

## Mermaid Use Case Diagram

```mermaid
graph TB
    subgraph Actors
        Admin[👤 Admin]
        SpecialUser[👤 Special User]
        RegularUser[👤 Regular User]
        Customer[👤 Customer]
        System[⚙️ System]
    end

    subgraph Authentication["Authentication"]
        UC_Login[Login]
        UC_Logout[Logout]
        UC_Register[Register]
        UC_ChangePassword[Change Password]
        UC_ViewProfile[View Profile]
        UC_EditAccount[Edit Account]
    end

    subgraph ProductMgmt["Product Management"]
        UC_AddProduct[Add Product]
        UC_EditProduct[Edit Product]
        UC_DeleteProduct[Delete Product]
        UC_ViewProducts[View Products]
        UC_SearchProducts[Search Products]
    end

    subgraph CategoryMgmt["Category Management"]
        UC_AddCategory[Add Category]
        UC_EditCategory[Edit Category]
        UC_DeleteCategory[Delete Category]
        UC_ViewCategories[View Categories]
    end

    subgraph VendorMgmt["Vendor Management"]
        UC_AddVendor[Add Vendor]
        UC_EditVendor[Edit Vendor]
        UC_DeleteVendor[Delete Vendor]
        UC_ViewVendors[View Vendors]
        UC_RateVendor[Rate Vendor]
        UC_ManageVendorProducts[Manage Vendor Products]
        UC_AddDeliveryHistory[Add Delivery History]
    end

    subgraph SalesMgmt["Sales Management"]
        UC_AddSale[Add Sale]
        UC_EditSale[Edit Sale]
        UC_DeleteSale[Delete Sale]
        UC_ViewSales[View Sales]
        UC_ViewSalesReports[View Sales Reports]
        UC_ViewDailySales[View Daily Sales]
        UC_ViewMonthlySales[View Monthly Sales]
        UC_ViewProfitChart[View Profit Chart]
    end

    subgraph OrderMgmt["Order Management"]
        UC_ViewAllOrders[View All Orders]
        UC_ViewPendingOrders[View Pending Orders]
        UC_ViewCompletedOrders[View Completed Orders]
        UC_CompleteOrder[Complete Order]
        UC_PlaceOrder[Place Order]
    end

    subgraph InvoiceMgmt["Invoice Management"]
        UC_GenerateInvoice[Generate Invoice]
        UC_ViewInvoices[View Invoices]
        UC_ViewInvoiceDetails[View Invoice Details]
        UC_DeleteInvoice[Delete Invoice]
    end

    subgraph UserMgmt["User Management"]
        UC_AddUser[Add User]
        UC_EditUser[Edit User]
        UC_DeleteUser[Delete User]
        UC_ViewUsers[View Users]
        UC_ManageGroups[Manage Groups]
    end

    subgraph MediaMgmt["Media Management"]
        UC_UploadMedia[Upload Media]
        UC_ViewMedia[View Media]
        UC_DeleteMedia[Delete Media]
    end

    subgraph ShopOps["Shop Operations"]
        UC_BrowseProducts[Browse Products]
        UC_AddToCart[Add to Cart]
        UC_ViewCart[View Cart]
        UC_RemoveFromCart[Remove from Cart]
        UC_Checkout[Checkout]
    end

    subgraph TaskMgmt["Task Management"]
        UC_AddTodo[Add To-Do]
        UC_EditTodo[Edit To-Do]
        UC_DeleteTodo[Delete To-Do]
        UC_ViewTodos[View To-Do List]
        UC_ToggleTodo[Toggle To-Do Status]
    end

    subgraph SystemAdmin["System Administration"]
        UC_ViewAuditLog[View Audit Log]
        UC_BackupData[Backup Data]
        UC_DeviceTracking[Device Tracking]
        UC_ViewDashboard[View Dashboard]
    end

    subgraph AI["AI Assistant"]
        UC_UseAIAssistant[Use AI Assistant]
        UC_QueryInventory[Query Inventory Data]
    end

    %% Admin connections
    Admin --> Authentication
    Admin --> ProductMgmt
    Admin --> CategoryMgmt
    Admin --> VendorMgmt
    Admin --> SalesMgmt
    Admin --> OrderMgmt
    Admin --> InvoiceMgmt
    Admin --> UserMgmt
    Admin --> MediaMgmt
    Admin --> TaskMgmt
    Admin --> SystemAdmin
    Admin --> AI

    %% Special User connections
    SpecialUser --> Authentication
    SpecialUser --> ProductMgmt
    SpecialUser --> VendorMgmt
    SpecialUser --> SalesMgmt
    SpecialUser --> OrderMgmt
    SpecialUser --> InvoiceMgmt
    SpecialUser --> MediaMgmt
    SpecialUser --> TaskMgmt
    SpecialUser --> UC_ViewDashboard

    %% Regular User connections
    RegularUser --> Authentication
    RegularUser --> UC_ViewProducts
    RegularUser --> UC_ViewCategories
    RegularUser --> UC_ViewSales
    RegularUser --> UC_ViewSalesReports
    RegularUser --> UC_ViewInvoices
    RegularUser --> TaskMgmt
    RegularUser --> UC_ViewDashboard

    %% Customer connections
    Customer --> ShopOps
    Customer --> UC_PlaceOrder

    %% System automation
    UC_CompleteOrder -.->|auto-generates| UC_GenerateInvoice
    System --> UC_CompleteOrder
    System --> UC_GenerateInvoice

    style Admin fill:#ff6b6b
    style SpecialUser fill:#4ecdc4
    style RegularUser fill:#45b7d1
    style Customer fill:#f7b731
    style System fill:#95a5a6
```

## Viewing the Diagrams

### PlantUML File (`use_case_diagram.puml`)
You can view the PlantUML diagram using:
- **VS Code**: Install the "PlantUML" extension
- **Online**: Upload to [plantuml.com/plantuml](http://www.plantuml.com/plantuml/uml/)
- **IntelliJ IDEA**: Built-in PlantUML support
- **Command line**: Install PlantUML and run `plantuml use_case_diagram.puml`

### Mermaid Diagram (This file)
The Mermaid diagram above can be viewed in:
- **VS Code**: Install the "Markdown Preview Mermaid Support" extension
- **GitHub**: Renders automatically in markdown files
- **Online**: Use [mermaid.live](https://mermaid.live)
- **Documentation tools**: Many markdown renderers support Mermaid

## Use Case Summary

### Actors
1. **Admin** - Full system access including administration
2. **Special User** - Extended privileges with product and order management
3. **Regular User** - Basic viewing and task management
4. **Customer** - Shop access for browsing and purchasing
5. **System** - Automated processes (order completion, invoice generation)

### Key Use Cases by Package

#### Authentication (All logged-in users)
- Login, Logout, Change Password, Profile Management

#### Product Management
- CRUD operations on products (Admin/Special User)
- View and search (All users)

#### Vendor Management
- Complete vendor lifecycle management (Admin)
- Vendor rating and delivery tracking

#### Sales & Reporting
- Sales entry and management
- Daily, monthly, and custom date range reports
- Profit charts and analytics

#### Order Processing
- Order placement (Customer)
- Order management and completion (Admin/Special User)
- Automatic invoice generation on order completion

#### System Administration (Admin only)
- User and group management
- Audit logs
- Data backup
- Device tracking
- AI Assistant integration

