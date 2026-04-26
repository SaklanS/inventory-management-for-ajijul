#!/usr/bin/env php
<?php
/**
 * Setup Script - Update Admin Password Hash
 * Run this once to set up the system with hashed passwords
 */

// Include configuration
require_once 'includes/config.php';

echo "=== Inventory Management System - Setup ===\n\n";

// Generate hashed password for admin (admin123)
$hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);

echo "Updating admin user with hashed password...\n";

// Update admin user
$sql = "UPDATE users SET password = '" . $conn->real_escape_string($hashedPassword) . "' 
        WHERE username = 'admin'";

if ($conn->query($sql)) {
    echo "✓ Admin password updated successfully\n";
    echo "✓ Username: admin\n";
    echo "✓ Password: admin123\n\n";
    
    // Verify user exists
    $result = $conn->query("SELECT id, username, email, role FROM users WHERE username = 'admin'");
    if ($row = $result->fetch_assoc()) {
        echo "User Details:\n";
        echo "  - ID: " . $row['id'] . "\n";
        echo "  - Username: " . $row['username'] . "\n";
        echo "  - Email: " . $row['email'] . "\n";
        echo "  - Role: " . $row['role'] . "\n";
    }
    
    echo "\n✓ Setup complete!\n";
    echo "\nYou can now login with:\n";
    echo "  URL: http://localhost/ajijul/\n";
    echo "  Username: admin\n";
    echo "  Password: admin123\n";
} else {
    echo "✗ Error updating password: " . $conn->error . "\n";
    exit(1);
}

$conn->close();
?>
