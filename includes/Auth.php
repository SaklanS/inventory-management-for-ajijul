<?php
/**
 * Authentication Middleware
 * Validates user session and protects endpoints
 */

class Auth {
    
    /**
     * Start session if not already started
     */
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated() {
        self::startSession();
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Get current user ID
     */
    public static function getUserId() {
        self::startSession();
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * Get current user data
     */
    public static function getUser() {
        self::startSession();
        
        if (!self::isAuthenticated()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role'],
            'full_name' => $_SESSION['full_name']
        ];
    }
    
    /**
     * Check if user has specific role
     */
    public static function hasRole($role) {
        self::startSession();
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }
    
    /**
     * Check if user is admin
     */
    public static function isAdmin() {
        return self::hasRole('admin');
    }
    
    /**
     * Require authentication - call at start of protected endpoint
     */
    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Authentication required',
                'data' => null
            ]);
            exit;
        }
    }
    
    /**
     * Require admin role
     */
    public static function requireAdmin() {
        self::requireAuth();
        
        if (!self::isAdmin()) {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'message' => 'Admin access required',
                'data' => null
            ]);
            exit;
        }
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        self::startSession();
        session_destroy();
    }
    
    /**
     * Check session timeout
     */
    public static function checkTimeout() {
        self::startSession();
        
        if (!self::isAuthenticated()) {
            return true;
        }
        
        $timeout = SESSION_TIMEOUT; // 1800 seconds (30 minutes)
        $lastActivity = $_SESSION['login_time'] ?? time();
        
        if (time() - $lastActivity > $timeout) {
            self::logout();
            return false;
        }
        
        // Update last activity
        $_SESSION['login_time'] = time();
        return true;
    }
}

?>
