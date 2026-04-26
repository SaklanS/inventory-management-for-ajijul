# Inventory Management System - Technical Documentation

## 1. Project Overview

**Project Name:** Inventory Management System (IMS)  
**Version:** 1.0.0  
**Start Date:** March 15, 2026  
**Status:** Initial Setup Complete

---

## 2. Technology Stack

| Component | Technology |
|-----------|-----------|
| Database | MySQL 5.7+ |
| Backend | PHP 7.4+ |
| Frontend | HTML5, CSS3, JavaScript (Vanilla) |
| Server | Apache (XAMPP) |
| Version Control | Git |

---

## 3. Database Schema Overview

### Tables Created:

1. **users** - User authentication and role management
2. **categories** - Product categories
3. **products** - Product inventory
4. **sales** - Sales transactions
5. **stock_movements** - Stock in/out tracking

### Views Created:

1. **v_low_stock_products** - Products below stock threshold
2. **v_sales_summary** - Daily sales summary

---

## 4. Setup Instructions

### Step 1: Create Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Import `database/schema.sql`
3. Verify database `ims_database` is created

### Step 2: Configure Backend
1. Update `config.php` with your MySQL credentials
2. Test database connection

### Step 3: Setup Frontend
1. Place frontend files in `/frontend` directory
2. Access via `http://localhost/ajijul/frontend/`

---

## 5. File Structure Reference

```
backend/
├── api/           # API endpoints (to be created)
├── controllers/   # Business logic (to be created)
└── models/        # Database models (to be created)

frontend/
├── css/           # Stylesheets (to be created)
├── js/            # JavaScript files (to be created)
└── index.html     # Main page (to be created)

database/
└── schema.sql     # Database schema ✓
```

---

## 6. Implementation Phases

### Phase 1: Introduction & Setup ✓
- ✓ Project structure created
- ✓ Git initialized
- ✓ Database schema designed
- ✓ Configuration file created

### Phase 2: Objectives (Next)
- Backend API development
- Database operations
- Frontend pages

### Phase 3: Database Operations
- CRUD operations
- Data validation

### Phase 4: Frontend Interface
- Dashboard
- Product management

---

## 7. Security Considerations

- ✓ Database credentials in `config.php` (add to .gitignore)
- ✓ User passwords hashed with SHA-256
- ⚠️ TODO: Implement input sanitization
- ⚠️ TODO: Add SQL injection prevention
- ⚠️ TODO: Implement authentication middleware

---

## 8. Default Credentials

| User | Password | Role |
|------|----------|------|
| admin | admin123 | Administrator |

⚠️ **IMPORTANT:** Change these credentials in production!

---

## 9. Next Steps

1. Create backend API endpoints for:
   - User authentication
   - Product CRUD operations
   - Sales recording

2. Develop Frontend pages for:
   - Login page
   - Dashboard
   - Product management
   - Sales recording

---

**Last Updated:** March 15, 2026
