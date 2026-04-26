# Inventory Management System - API Documentation

## Overview

The IMS Backend API provides RESTful endpoints for managing products, categories, and sales transactions. All responses are in JSON format.

---

## Base URL

```
http://localhost/ajijul/api/v1
```

---

## API Response Format

### Success Response
```json
{
    "status": "success",
    "message": "Operation successful",
    "data": { ... }
}
```

### Error Response
```json
{
    "status": "error",
    "message": "Error description",
    "data": null
}
```

### Paginated Response
```json
{
    "status": "success",
    "message": "Data retrieved successfully",
    "pagination": {
        "total": 50,
        "page": 1,
        "limit": 10,
        "pages": 5
    },
    "data": [ ... ]
}
```

---

## PRODUCTS API

### List Products
**Endpoint:** `GET /products.php?action=list`

**Query Parameters:**
- `page` (int, default: 1) - Page number
- `limit` (int, default: 10) - Items per page (max: 100)
- `search` (string) - Search by name or SKU
- `category` (int) - Filter by category ID

**Example Request:**
```
GET http://localhost/ajijul/api/v1/products.php?action=list&page=1&limit=10&search=laptop&category=1
```

**Response:**
```json
{
    "status": "success",
    "message": "Products retrieved successfully",
    "pagination": {
        "total": 25,
        "page": 1,
        "limit": 10,
        "pages": 3
    },
    "data": [
        {
            "id": 1,
            "name": "Laptop",
            "category_id": 1,
            "category_name": "Electronics",
            "description": "High-performance laptop",
            "price": "999.99",
            "quantity": 15,
            "sku": "LAP001",
            "low_stock_threshold": 10,
            "is_active": 1,
            "created_at": "2026-03-15 10:30:00",
            "updated_at": "2026-03-15 10:30:00"
        }
    ]
}
```

---

### Get Single Product
**Endpoint:** `GET /products.php?action=get&id=1`

**Response:** Returns single product object

---

### Create Product
**Endpoint:** `POST /products.php`

**Request Body:**
```json
{
    "name": "Mouse",
    "category_id": 1,
    "description": "Wireless mouse",
    "price": 29.99,
    "quantity": 50,
    "sku": "MOU001",
    "low_stock_threshold": 5
}
```

**Required Fields:** `name`, `category_id`, `price`, `quantity`

**Response:**
```json
{
    "status": "success",
    "message": "Product created successfully",
    "data": {
        "id": 2,
        "name": "Mouse",
        ...
    }
}
```

---

### Update Product
**Endpoint:** `PUT /products.php?id=1`

**Request Body:**
```json
{
    "name": "Updated Mouse",
    "price": 34.99,
    "quantity": 45
}
```

**Note:** Only provided fields are updated

---

### Delete Product
**Endpoint:** `DELETE /products.php?id=1`

**Response:**
```json
{
    "status": "success",
    "message": "Product deleted successfully",
    "data": {
        "id": 1
    }
}
```

---

## CATEGORIES API

### List Categories
**Endpoint:** `GET /categories.php?action=list`

**Example Request:**
```
GET http://localhost/ajijul/api/v1/categories.php?action=list
```

---

### Create Category
**Endpoint:** `POST /categories.php`

**Request Body:**
```json
{
    "category_name": "Accessories",
    "description": "Product accessories"
}
```

**Required Fields:** `category_name`

---

### Update Category
**Endpoint:** `PUT /categories.php?id=1`

**Request Body:**
```json
{
    "category_name": "Updated Accessories",
    "description": "Updated description"
}
```

---

### Delete Category
**Endpoint:** `DELETE /categories.php?id=1`

---

## SALES API

### List Sales
**Endpoint:** `GET /sales.php?action=list`

**Query Parameters:**
- `page` (int, default: 1)
- `limit` (int, default: 10)
- `date_from` (string, format: YYYY-MM-DD) - Filter by start date
- `date_to` (string, format: YYYY-MM-DD) - Filter by end date

**Example Request:**
```
GET http://localhost/ajijul/api/v1/sales.php?action=list&page=1&limit=10&date_from=2026-03-01&date_to=2026-03-31
```

---

### Get Single Sale
**Endpoint:** `GET /sales.php?action=get&id=1`

---

### Record Sale
**Endpoint:** `POST /sales.php`

**Request Body:**
```json
{
    "product_id": 1,
    "quantity": 5,
    "unit_price": 99.99,
    "total_price": 499.95,
    "notes": "Customer order"
}
```

**Required Fields:** `product_id`, `quantity`, `unit_price`, `total_price`

**Features:**
- Automatically checks product stock
- Updates product quantity
- Records stock movement
- Returns error if insufficient stock

**Response:**
```json
{
    "status": "success",
    "message": "Sale recorded successfully",
    "data": {
        "id": 1,
        "product_id": 1,
        "quantity": 5,
        "unit_price": "99.99",
        "total_price": "499.95",
        "sale_date": "2026-03-15 14:30:00",
        "created_by": 1,
        "notes": "Customer order"
    }
}
```

---

### Update Sale
**Endpoint:** `PUT /sales.php?id=1`

---

### Delete Sale
**Endpoint:** `DELETE /sales.php?id=1`

---

## Error Codes

| Code | Message | Meaning |
|------|---------|---------|
| 200 | Success | Request successful |
| 201 | Created | Resource created successfully |
| 400 | Bad Request | Invalid request or missing required fields |
| 401 | Unauthorized | Authentication required |
| 404 | Not Found | Resource not found |
| 405 | Method Not Allowed | HTTP method not allowed |
| 500 | Internal Server Error | Server error |

---

## JavaScript API Client

The frontend uses `js/api.js` to interact with the backend.

### Usage Examples

#### Get Products
```javascript
const response = await API.products.list(page, limit, search, category);
```

#### Create Product
```javascript
const response = await API.products.create({
    name: 'Product Name',
    category_id: 1,
    price: 99.99,
    quantity: 10
});
```

#### Record Sale
```javascript
const response = await API.sales.create({
    product_id: 1,
    quantity: 5,
    unit_price: 99.99,
    total_price: 499.95
});
```

---

## Testing the API

### Using cURL

#### Get Products
```bash
curl "http://localhost/ajijul/api/v1/products.php?action=list"
```

#### Create Product
```bash
curl -X POST http://localhost/ajijul/api/v1/products.php \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Product","category_id":1,"price":99.99,"quantity":10}'
```

#### Record Sale
```bash
curl -X POST http://localhost/ajijul/api/v1/sales.php \
  -H "Content-Type: application/json" \
  -d '{"product_id":1,"quantity":5,"unit_price":99.99,"total_price":499.95}'
```

### Using Postman

1. Import the API endpoints
2. Set request type (GET, POST, PUT, DELETE)
3. Add JSON body for POST/PUT requests
4. Send request

---

## Database Tables

### Products Table
- `id` - Primary key
- `name` - Product name
- `category_id` - Foreign key to categories
- `price` - Product price
- `quantity` - Current stock quantity
- `sku` - Stock keeping unit
- `low_stock_threshold` - Alert threshold
- `is_active` - Active status

### Categories Table
- `id` - Primary key
- `category_name` - Category name
- `description` - Category description
- `is_active` - Active status

### Sales Table
- `id` - Primary key
- `product_id` - Foreign key to products
- `quantity` - Quantity sold
- `unit_price` - Price per unit
- `total_price` - Total transaction value
- `sale_date` - Transaction date/time
- `created_by` - User who recorded sale
- `notes` - Additional notes

### Stock Movements Table
- `id` - Primary key
- `product_id` - Product affected
- `movement_type` - 'in', 'out', or 'adjustment'
- `quantity` - Quantity moved
- `reference_type` - Type of reference (e.g., 'sales')
- `reference_id` - ID of reference
- `created_by` - User who created movement

---

**Last Updated:** March 15, 2026
