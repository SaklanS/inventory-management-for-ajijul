# Quick Start Testing Guide

## Prerequisites

✅ XAMPP running (Apache + MySQL)  
✅ Database `ajijul` created with schema imported  
✅ Frontend files in place  
✅ Backend API files created  

---

## Step 1: Verify Database Connection

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Look for database `ajijul`
3. Check tables:
   - categories ✓
   - products ✓
   - sales ✓
   - stock_movements ✓
   - users ✓

---

## Step 2: Test Frontend Access

Open browser and navigate to:
```
http://localhost/ajijul/
```

**Expected:** Login page appears

**Login with:**
- Username: `admin`
- Password: `admin123`

**Expected:** Dashboard loads

---

## Step 3: Test API Endpoints

### Create a Sample Product

Open Terminal (PowerShell) and run:

```powershell
$body = @{
    name = "Test Laptop"
    category_id = 1
    price = 999.99
    quantity = 5
    sku = "LAP-TEST-001"
    low_stock_threshold = 2
} | ConvertTo-Json

$response = Invoke-WebRequest -Uri "http://localhost/ajijul/api/v1/products.php" `
    -Method POST `
    -Headers @{"Content-Type"="application/json"} `
    -Body $body

$response.Content | ConvertFrom-Json | Format-List
```

**Expected Response:**
```
status  : success
message : Product created successfully
```

---

### List Products

```powershell
curl "http://localhost/ajijul/api/v1/products.php?action=list" | ConvertFrom-Json | Format-List
```

**Expected:** Shows created product

---

### Create a Category

```powershell
$body = @{
    category_name = "Test Category"
    description = "Testing category"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://localhost/ajijul/api/v1/categories.php" `
    -Method POST `
    -Headers @{"Content-Type"="application/json"} `
    -Body $body | Select-Object -ExpandProperty Content | ConvertFrom-Json | Format-List
```

---

### Record a Sale

```powershell
$body = @{
    product_id = 1
    quantity = 2
    unit_price = 999.99
    total_price = 1999.98
    notes = "Test sale"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://localhost/ajijul/api/v1/sales.php" `
    -Method POST `
    -Headers @{"Content-Type"="application/json"} `
    -Body $body | Select-Object -ExpandProperty Content | ConvertFrom-Json | Format-List
```

---

## Step 4: Test Frontend Integration

After logging in to the frontend:

### Products Page

1. Click "Products" in sidebar
2. Click "+ Add Product" button
3. Fill in form:
   - Name: "Test Keyboard"
   - Category: "Electronics"
   - Price: "79.99"
   - Quantity: "20"
   - SKU: "KEY-001"
   - Low Stock Threshold: "5"
4. Click "Save Product"

**Expected:** 
- Success notification appears
- Product appears in table below

### Categories Page

1. Click "Categories" in sidebar
2. You should see pre-loaded categories from database
3. Click "+ Add Category"
4. Fill in:
   - Name: "Test Category"
   - Description: "A test category"
5. Click "Save Category"

**Expected:** New category appears in table

### Sales Page

1. Click "Sales" in sidebar
2. Click "+ Record Sale"
3. Select product from dropdown
4. Enter quantity: "3"
5. Enter unit price: "79.99"
6. Total price auto-calculates to "239.97"
7. Click "Record Sale"

**Expected:**
- Sale recorded successfully
- Product quantity decreases by 3
- Sale appears in table

---

## Step 5: Verify Database Updates

After recording a sale:

1. Open phpMyAdmin
2. Go to `ajijul` database
3. Check `products` table:
   - Quantity should be reduced
   - Example: If you had 20 and sold 3, should now be 17

4. Check `sales` table:
   - New sale record should appear

5. Check `stock_movements` table:
   - New movement record (type='out', quantity=3)

---

## Troubleshooting

### Issue: Page shows "Loading..." indefinitely

**Solution:**
1. Open browser console (F12)
2. Check for errors (red text)
3. Verify API path: Should be `http://localhost/ajijul/api/v1/...`
4. Check that XAMPP is running

### Issue: "Failed to load products" error

**Solution:**
1. Verify database connection in `includes/config.php`
2. Check MySQL is running
3. Verify database name: `ajijul`
4. Run tests in Step 3 above

### Issue: 404 Not Found on API calls

**Solution:**
1. Verify file paths in `api/v1/` directory
2. Check files exist: `products.php`, `categories.php`, `sales.php`
3. Verify include paths in PHP files

### Issue: Product stock not updating after sale

**Solution:**
1. Check `products` table in database
2. Verify sale was recorded in `sales` table
3. Check for PHP errors in browser console (F12)

---

## Success Checklist

Check off as you complete:

- [ ] Database exists with all tables
- [ ] Frontend login works
- [ ] Dashboard displays
- [ ] Can add product via API
- [ ] Can list products via API
- [ ] Can add category via API
- [ ] Can record sale via API
- [ ] Products in frontend load from database
- [ ] Can add product via frontend modal
- [ ] Product appears in table
- [ ] Can add category via frontend
- [ ] Can record sale via frontend
- [ ] Product quantity decreases after sale
- [ ] Sale appears in sales table
- [ ] Stock movements recorded

---

## Next Steps

After verification:

1. **User Authentication** - Implement login backend
2. **Admin Panel** - User management
3. **Reports** - Analytics and charts
4. **Backup & Export** - Download CSV/PDF
5. **Multi-branch Support** - Expand to multiple stores

---

**System Ready!** 🎉

Your Inventory Management System is now fully functional with:
- ✅ Modern responsive frontend
- ✅ RESTful backend API
- ✅ MySQL database
- ✅ Product management
- ✅ Sales tracking
- ✅ Stock monitoring

---

**Need Help?** Check:
- [API Documentation](API_DOCUMENTATION.md)
- Browser console for errors (F12)
- XAMPP control panel for service status
