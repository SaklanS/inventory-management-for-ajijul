# Inventory Management System - System Test Guide

## System Overview

**Current Implementation Status:**
- ✅ Database: MySQL with 6 tables (users, products, categories, inventory_movements, sales_details, sales)
- ✅ Backend: PHP RESTful API with authentication
- ✅ Frontend: Modern HTML/CSS interface with session management
- ✅ Authentication: Bcrypt password hashing with PHP sessions
- ✅ API Protection: All endpoints require authentication

## Pre-Test Checklist

1. **Database**
   ```bash
   # Verify XAMPP is running
   # MySQL should be accessible on localhost:3306
   # Database: ajijul
   ```

2. **File Structure**
   ```
   c:\xampp\htdocs\ajijul\
   ├── index.html                 (Login page)
   ├── dashboard.html             (Main dashboard)
   ├── products.html              (Product management)
   ├── categories.html            (Category management)
   ├── sales.html                 (Sales recording)
   ├── reports.html               (Reports view)
   ├── css/modern.css             (Styling)
   ├── js/app.js                  (App logic & auth checks)
   ├── js/api.js                  (API client)
   ├── includes/
   │   ├── config.php             (DB config)
   │   ├── Database.php           (DB helper)
   │   ├── Response.php           (JSON response)
   │   └── Auth.php               (Auth middleware)
   ├── api/v1/
   │   ├── auth.php               (Authentication endpoint)
   │   ├── products.php           (Products API)
   │   ├── categories.php         (Categories API)
   │   └── sales.php              (Sales API)
   └── setup.php                  (Setup script - already run)
   ```

## Test Cases

### Test 1: Database Connection
**Objective:** Verify database is accessible

```php
// Quick test - create temp file test.php:
<?php
require 'includes/config.php';

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }
    echo "✓ Database connection successful";
    $conn->close();
} catch (Exception $e) {
    echo "✗ Connection error: " . $e->getMessage();
}
?>
```

**Expected Result:** "✓ Database connection successful"

---

### Test 2: Login Page Load
**Objective:** Verify login page loads without errors

**Steps:**
1. Open browser: `http://localhost/ajijul/`
2. Should see login form with:
   - Username input field
   - Password input field
   - "Sign In" button
   - Demo credentials shown

**Expected Result:** Login page displays properly, no console errors

---

### Test 3: Invalid Login (Negative Test)
**Objective:** Verify system rejects invalid credentials

**Steps:**
1. Enter username: `invalid_user`
2. Enter password: `wrong_password`
3. Click "Sign In"

**Expected Result:**
- Error notification: "Login failed" or "Invalid username or password"
- Still on login page
- Session storage is empty

---

### Test 4: Valid Login
**Objective:** Verify authentication works with correct credentials

**Steps:**
1. Go to `http://localhost/ajijul/`
2. Enter username: `admin`
3. Enter password: `admin123`
4. Click "Sign In"

**Expected Result:**
- Page redirects to `dashboard.html`
- Dashboard loads with user data
- Console should show no errors
- Session storage contains:
  - `user_id: 1`
  - `username: admin`
  - `email: admin@ims.local`
  - `role: admin`

**Verification Steps:**
```javascript
// In browser console:
console.log(sessionStorage.getItem('username'));
// Should output: admin

console.log(sessionStorage.getItem('role'));
// Should output: admin
```

---

### Test 5: Dashboard Access (Authenticated)
**Objective:** Verify dashboard loads for authenticated users

**Steps:**
1. After successful login, dashboard should show:
   - Sidebar with navigation menu
   - User profile section (Admin / administrator)
   - Main dashboard content with stats
   - "Total Products" card
   - "Low Stock Items" card
   - "Sales Today" card
   - "Categories" card
   - Quick access feature cards

**Expected Result:**
- Dashboard fully loads with all sections
- Sidebar shows logged-in user
- No console errors
- All feature cards are clickable

---

### Test 6: Products API (Protected Endpoint)
**Objective:** Verify API endpoints require authentication

**Steps:**
1. Open browser console (F12)
2. Try to access products without session:
```javascript
fetch('http://localhost/ajijul/api/v1/products.php?action=list')
    .then(r => r.json())
    .then(d => console.log(d));
```

**Expected Result (Unauthorized):**
```json
{
  "status": "error",
  "message": "Unauthorized access. Please login first.",
  "data": null
}
```

**Steps (Authorized):**
1. Login first (complete Test 4)
2. In console with active session:
```javascript
fetch('http://localhost/ajijul/api/v1/products.php?action=list', {
    method: 'GET',
    credentials: 'include',
    headers: {'Content-Type': 'application/json'}
})
    .then(r => r.json())
    .then(d => console.log(d));
```

**Expected Result (Authorized):**
```json
{
  "status": "success",
  "message": "Products retrieved successfully",
  "data": [
    // Array of products (or empty if no products added yet)
  ]
}
```

---

### Test 7: Product Management Page
**Objective:** Verify products page loads and connects to API

**Steps:**
1. After login, click "Products" in sidebar
2. Page should load with:
   - "Add New Product" button
   - List of products (initially empty)
   - Search/filter options
   - Table structure ready for data

**Expected Result:**
- Products page loads without errors
- Form and table are visible
- No console errors

---

### Test 8: Category Management
**Objective:** Verify categories page works

**Steps:**
1. Click "Categories" in sidebar
2. Should display category management interface

**Expected Result:**
- Categories page loads with:
  - "Add New Category" button
  - Category list
  - No console errors

---

### Test 9: Logout Function
**Objective:** Verify logout clears session and returns to login

**Steps:**
1. While logged in, click "Logout" button (in sidebar footer)
2. System should redirect to login page

**Expected Result:**
- Redirects to `index.html`
- Session storage is cleared
- Trying to access dashboard manually (in URL bar) redirects to login
- Cannot access other pages without logging in again

**Verification:**
```javascript
// In browser console after logout:
console.log(sessionStorage.getItem('username'));
// Should be: null
```

---

### Test 10: Session Timeout Check
**Objective:** Verify pages check for valid session

**Steps:**
1. Login successfully
2. Manually clear session storage: `sessionStorage.clear()`
3. Navigate to any protected page (e.g., click "Products")

**Expected Result:**
- Page redirects to login immediately
- Error message or redirect happens
- Cannot access protected content without session

---

### Test 11: Create Product via API
**Objective:** Verify product creation works through API

**Steps:**
1. Login first
2. In browser console (with valid session):
```javascript
fetch('http://localhost/ajijul/api/v1/products.php?action=create', {
    method: 'POST',
    credentials: 'include',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
        name: 'Test Product',
        description: 'Test Description',
        price: 99.99,
        category_id: 1,
        quantity: 100
    })
})
    .then(r => r.json())
    .then(d => console.log(d));
```

**Expected Result:**
```json
{
  "status": "success",
  "message": "Product created successfully",
  "data": {
    "id": 1,
    "name": "Test Product",
    "description": "Test Description",
    "price": 99.99,
    "category_id": 1,
    "quantity": 100
  }
}
```

---

### Test 12: Create Sale (with User Attribution)
**Objective:** Verify sales are attributed to logged-in user

**Steps:**
1. Login as admin (Test 4)
2. In browser console:
```javascript
fetch('http://localhost/ajijul/api/v1/sales.php?action=create', {
    method: 'POST',
    credentials: 'include',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
        product_id: 1,
        quantity: 2,
        customer_name: 'John Doe',
        customer_email: 'john@example.com',
        unit_price: 99.99,
        total_amount: 199.98
    })
})
    .then(r => r.json())
    .then(d => console.log(d));
```

**Expected Result:**
- Sale created successfully
- Sale is attributed to current user (ID: 1 for admin)
- Stock automatically deducted
- Inventory movement recorded

---

## Troubleshooting

### Issue: "Database connection failed"
**Solution:**
1. Ensure XAMPP MySQL is running
2. Check `includes/config.php` has correct credentials
3. Verify database `ajijul` exists

### Issue: "Login page loads but form doesn't work"
**Solution:**
1. Check browser console (F12) for JavaScript errors
2. Verify `js/api.js` is loaded correctly
3. Check that `api/v1/auth.php` exists and is readable

### Issue: "After login, redirects back to login"
**Solution:**
1. Check if `setup.php` was run successfully
2. Verify admin user exists in database with hashed password
3. Check browser accepts session cookies (check Privacy mode)

### Issue: "API returns 401 Unauthorized"
**Solution:**
1. Ensure you're sending `credentials: 'include'` in fetch requests
2. Verify session is set in `$_SESSION`
3. Check PHP session settings in `php.ini`

### Issue: "Can access endpoints without login"
**Solution:**
1. Verify all API files have `Auth::requireAuth()` call
2. Check `includes/Auth.php` exists and is included
3. Verify `session_start()` is first line in each API file

---

## API Endpoints Reference

### Authentication
- **Login:** `POST /api/v1/auth.php?action=login`
  - Body: `{"username": "admin", "password": "admin123"}`
  - Returns: User data with token

- **Check Auth:** `GET /api/v1/auth.php?action=check`
  - Returns: Current user info or 401

- **Logout:** `GET /api/v1/auth.php?action=logout`
  - Returns: Logout confirmation

### Protected Endpoints (Require Authentication)

- **Products List:** `GET /api/v1/products.php?action=list`
- **Create Product:** `POST /api/v1/products.php?action=create`
- **Categories List:** `GET /api/v1/categories.php?action=list`
- **Create Category:** `POST /api/v1/categories.php?action=create`
- **Sales List:** `GET /api/v1/sales.php?action=list`
- **Create Sale:** `POST /api/v1/sales.php?action=create`

---

## Success Criteria

✅ **System is working correctly when:**
1. Login page loads without errors
2. Valid credentials (admin/admin123) allow login
3. Invalid credentials prevent login
4. Dashboard loads after successful login
5. Session is stored in sessionStorage
6. All API endpoints return 401 without valid session
7. API endpoints work with valid session
8. Logout clears session and returns to login
9. Products can be created and listed
10. Sales are attributed to logged-in user
11. Stock is automatically deducted on sales
12. No console errors throughout testing

---

## Next Steps (Future Enhancements)

1. ⭐ **User Management:** Create admin panel to manage users
2. ⭐ **Role-Based Access:** Implement staff role with limited permissions
3. ⭐ **Reports:** Generate inventory and sales reports
4. ⭐ **Dashboard Stats:** Load real data from database
5. ⭐ **Input Validation:** Client-side form validation
6. ⭐ **File Upload:** Product images
7. ⭐ **Audit Logging:** Track all changes
8. ⭐ **API Rate Limiting:** Prevent abuse
9. ⭐ **Email Notifications:** Alerts for low stock
10. ⭐ **Mobile Responsive:** Optimize for mobile devices

---

**Last Updated:** After implementing authentication system
**Status:** Ready for testing
**Tester:** Manual QA steps provided above
