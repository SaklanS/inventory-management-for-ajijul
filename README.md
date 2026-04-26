# Inventory Management System (IMS)

A database-driven inventory management application designed to help small businesses manage product records, track stock levels, and record sales transactions.

## Introduction

The Inventory Management System (IMS) is a comprehensive solution that replaces manual record-keeping with an automated and reliable database-driven application. It provides real-time inventory tracking, sales management, and low stock alerts.

## Quick Start

### Prerequisites
- XAMPP (Apache + MySQL + PHP) installed
- MySQL running
- PHP 7.4 or higher
- Git (optional, for version control)

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd ajijul
   ```

2. **Create the database**
   - Open phpMyAdmin at `http://localhost/phpmyadmin`
   - Import the SQL schema: `database/schema.sql`

3. **Configure the connection**
   - Update `config.php` with your database credentials

4. **Start using the application**
   - Access the frontend at `http://localhost/ajijul/frontend/`

## Project Structure

```
ajijul/
├── backend/              # PHP backend files
│   ├── api/             # API endpoints
│   ├── controllers/     # Business logic
│   └── models/          # Database models
├── frontend/            # HTML, CSS, JavaScript
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript files
│   └── index.html      # Main entry point
├── database/           # Database files
│   └── schema.sql      # Database schema
├── docs/               # Documentation
├── config.php          # Configuration file
├── README.md           # This file
└── .gitignore          # Git ignore rules
```

## Key Features

- ✅ Product Management (Add, Update, Delete)
- ✅ Stock Management (Automatic quantity updates)
- ✅ Sales Management (Record and track transactions)
- ✅ Low Stock Notification System
- ✅ User Authentication and Role Management

## Technologies Used

- **Database:** MySQL
- **Backend:** PHP
- **Frontend:** HTML, CSS, JavaScript
- **Version Control:** Git

## System Requirements

### Database Tables
- `users` - User credentials and roles
- `categories` - Product categories
- `products` - Product details
- `sales` - Sales transactions

## Usage

### For Administrators
- Dashboard access
- User management
- Product and category management
- View reports

### For Staff
- View products
- Record sales
- Check stock levels

## Security Notes

- Store sensitive information in `config.php` (not in repository)
- Always sanitize user inputs
- Use prepared statements for database queries
- Implement proper authentication and authorization

## Future Enhancements

- Advanced reporting and analytics
- Export to PDF/Excel
- Multi-branch support
- REST API
- Mobile application
- Stock prediction using analytics

## Contributing

Please follow the Git workflow:
1. Create a feature branch
2. Make changes
3. Submit a pull request

## Support

For issues or questions, please refer to the documentation in the `docs/` folder.

## Version

Current Version: 1.0.0 (Initial Release)

---

**Last Updated:** March 15, 2026
