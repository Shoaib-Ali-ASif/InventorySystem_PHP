# AI Inventory Assistant - Natural Language Prompt Interface

## Overview
The AI Inventory Assistant is an intelligent, natural language interface that allows users to interact with the inventory management system using conversational queries. It provides real-time data access, smart suggestions, and actionable commands for all inventory-related tasks.

## Features

### ✅ Natural Language Queries
Users can ask questions in plain English:
- **Stock Queries**: "Which products are low in stock?", "Show items with quantity below 5"
- **Sales Queries**: "Show all sales from last week", "What are today's sales?"
- **Vendor Queries**: "List all vendors", "Show products supplied by Vendor X"
- **Product Queries**: "List all products", "Show top selling products"
- **Order Queries**: "Show pending orders", "List completed orders"
- **Reorder Queries**: "What should I reorder today?", "Generate purchase order"

### ✅ Actionable Commands
The assistant can guide or execute tasks:
- Create purchase orders
- Generate invoices
- Mark products as sold
- Navigate to relevant pages

### ✅ Real-Time Data Integration
Fetches live data from:
- Products table
- Sales table
- Vendors table
- Orders table
- Invoices table
- Delivery history

### ✅ Smart Suggestions
Intelligent recommendations based on:
- **Stock Levels**: Identifies products needing reorder
- **Sales Trends**: Suggests top-selling products
- **Vendor Performance**: Recommends best vendors
- **Reorder Calculations**: Suggests optimal reorder quantities based on sales velocity

### ✅ User-Friendly Interface
- Clean, modern chat interface
- Typing indicators
- Query history (last 10 queries)
- Suggestion chips for quick actions
- Responsive design
- Real-time updates

### ✅ Extensible Architecture
- Rule-based processing (current implementation)
- Easy to extend with AI/ML integration
- Modular query handlers
- Plugin architecture for new query types

## Usage

### Accessing the Interface
1. Navigate to **AI Assistant** in the admin menu
2. The chat interface will open
3. Start typing your query or click a suggestion chip

### Example Queries

#### Stock Management
```
"Which products are low in stock?"
"Show products with quantity below 10"
"What items are out of stock?"
```

#### Sales Reports
```
"Show all sales from last week"
"What are today's sales?"
"Show sales from last month"
"Display revenue for yesterday"
```

#### Vendor Information
```
"List all vendors"
"Show products supplied by ABC Vendor"
"Which vendor supplies Product X?"
```

#### Product Information
```
"List all products"
"Show top 20 products"
"List best selling products"
```

#### Orders
```
"Show pending orders"
"List completed orders"
"Show all orders"
```

#### Reordering
```
"What should I reorder today?"
"Generate purchase order for low stock items"
"Show reorder suggestions"
```

## Architecture

### File Structure
```
prompt_interface.php          # Main chat UI
ajax/process_prompt.php       # API endpoint
includes/prompt_processor.php # Query processing engine
includes/prompt_suggestions.php # Smart suggestions
```

### Query Processing Flow
1. User submits query → `prompt_interface.php`
2. JavaScript sends AJAX request → `ajax/process_prompt.php`
3. PromptProcessor analyzes query → `includes/prompt_processor.php`
4. Query handler processes request → Database queries
5. Results formatted and returned → JSON response
6. UI displays results → Chat interface

### Query Type Detection
The system uses keyword matching to detect query types:
- **Stock Queries**: "stock", "inventory", "quantity", "low stock"
- **Sales Queries**: "sales", "sold", "revenue", "profit"
- **Vendor Queries**: "vendor", "supplier", "supplied by"
- **Order Queries**: "order", "orders", "pending", "completed"
- **Reorder Queries**: "reorder", "purchase order", "what to reorder"
- **Product Queries**: "product", "products", "items", "list"

### Smart Suggestions Engine
The `PromptSuggestions` class provides:
- **Reorder Calculations**: Based on sales velocity and current stock
- **Low Stock Alerts**: Automatic threshold detection
- **Top Products**: Best sellers analysis
- **Vendor Performance**: Delivery and rating metrics

## Extending the System

### Adding New Query Types

1. **Add detection method** in `PromptProcessor`:
```php
private function isNewQueryType($query) {
    $keywords = ['keyword1', 'keyword2'];
    return $this->containsKeywords($query, $keywords);
}
```

2. **Add handler method**:
```php
private function handleNewQueryType($query) {
    // Your query logic here
    return [
        'response' => 'Response text',
        'data' => $dataArray,
        'suggestions' => ['Suggestion 1', 'Suggestion 2']
    ];
}
```

3. **Add to main process method**:
```php
if ($this->isNewQueryType($query)) {
    return $this->handleNewQueryType($query);
}
```

### Integrating AI/ML

The system is designed to be easily extended with AI:

1. **Replace keyword matching** with NLP model
2. **Add AI service** (OpenAI, Google AI, etc.)
3. **Modify `process()` method** to call AI service
4. **Format AI response** to match expected structure

Example AI integration:
```php
private function processWithAI($query) {
    $aiService = new AIService();
    $intent = $aiService->detectIntent($query);
    $entities = $aiService->extractEntities($query);
    
    return $this->handleIntent($intent, $entities);
}
```

## Configuration

### Low Stock Threshold
Default threshold is 10 units. Can be customized in queries:
```
"Show products with quantity below 5"
```

### Query History
Stored in browser localStorage (last 10 queries)

### Result Limits
- Default: 50 results per query
- Can be specified: "Show top 20 products"

## Best Practices

1. **Be Specific**: More specific queries yield better results
   - ✅ "Show sales from last week"
   - ❌ "Show sales"

2. **Use Keywords**: Include relevant keywords
   - ✅ "Which products are low in stock?"
   - ❌ "What's missing?"

3. **Time Periods**: Specify time periods for sales queries
   - ✅ "Show sales from last month"
   - ❌ "Show sales"

4. **Vendor Names**: Use exact vendor names when possible
   - ✅ "Show products supplied by ABC Vendor"
   - ❌ "Show vendor products"

## Troubleshooting

### Query Not Recognized
- Try rephrasing with more keywords
- Use suggestion chips for examples
- Check query history for similar queries

### No Results Returned
- Verify data exists in database
- Check date ranges for time-based queries
- Ensure proper permissions

### Slow Response
- Check database indexes
- Optimize complex queries
- Consider caching for frequent queries

## Future Enhancements

Potential improvements:
- **Voice Input**: Speech-to-text integration
- **AI Integration**: OpenAI/Google AI for better understanding
- **Predictive Analytics**: ML-based forecasting
- **Multi-language Support**: Query in different languages
- **Advanced Filtering**: Complex query combinations
- **Export Results**: Download query results as CSV/PDF
- **Scheduled Reports**: Automated daily/weekly reports
- **Mobile App**: Native mobile interface

## Security

- All queries require authentication
- SQL injection protection via prepared statements
- Input sanitization
- Permission checks (level 3+ required)
- Rate limiting (can be added)

## Performance

- Efficient database queries
- Indexed columns for fast lookups
- Pagination for large result sets
- Client-side caching of query history

---

**Version**: 1.0  
**Last Updated**: 2025  
**Status**: Production Ready
