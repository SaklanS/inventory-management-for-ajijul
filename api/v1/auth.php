<?php
/**
 * Authentication API Endpoint
 * Handles user login and session management
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once '../../includes/config.php';
require_once '../../includes/Response.php';
require_once '../../includes/Database.php';
require_once '../../includes/Auth.php';

$db = new Database($conn);
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

try {
    switch($method) {
        case 'POST':
            if ($action === 'login') {
                handleLogin($db);
            } elseif ($action === 'register') {
                handleRegister($db);
            } else {
                Response::badRequest('Invalid action');
            }
            break;
        case 'GET':
            if ($action === 'check') {
                handleCheckAuth();
            } elseif ($action === 'logout') {
                handleLogout();
            } else {
                Response::badRequest('Invalid action');
            }
            break;
        default:
            Response::error('Method not allowed', 405);
    }
} catch(Exception $e) {
    Response::serverError($e->getMessage());
}

/**
 * Handle user login
 */
function handleLogin($db) {
    $input = getJsonInput();
    
    // Validate required fields
    if (empty($input['username']) || empty($input['password'])) {
        Response::badRequest('Username and password are required');
    }
    
    $username = trim($input['username']);
    $password = $input['password'];
    
    // Find user in database
    global $conn;
    $sql = "SELECT * FROM users WHERE username = '" . $conn->real_escape_string($username) . "' AND is_active = 1";
    $user = $db->getOne($sql);
    
    if (!$user) {
        Response::error('Invalid username or password', 401);
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        Response::error('Invalid username or password', 401);
    }
    
    // Create session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['login_time'] = time();
    
    // Prepare response - don't send password
    $userData = [
        'id' => $user['id'],
        'username' => $user['username'],
        'email' => $user['email'],
        'full_name' => $user['full_name'],
        'role' => $user['role'],
        'session_token' => session_id()
    ];
    
    Response::success($userData, 'Login successful', 200);
}

/**
 * Handle user registration
 */
function handleRegister($db) {
    $input = getJsonInput();
    
    // Validate required fields
    $required = ['username', 'password', 'email', 'full_name'];
    foreach($required as $field) {
        if (empty($input[$field])) {
            Response::badRequest("Field '$field' is required");
        }
    }
    
    $username = trim($input['username']);
    $email = trim($input['email']);
    $password = $input['password'];
    $full_name = trim($input['full_name']);
    global $conn;
    
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        Response::badRequest('Invalid email format');
    }
    
    // Validate password strength
    if (strlen($password) < 6) {
        Response::badRequest('Password must be at least 6 characters');
    }
    
    // Check if username already exists
    $existing = $db->getOne("SELECT id FROM users WHERE username = '" . $conn->real_escape_string($username) . "'");
    if ($existing) {
        Response::badRequest('Username already exists');
    }
    
    // Check if email already exists
    $existing = $db->getOne("SELECT id FROM users WHERE email = '" . $conn->real_escape_string($email) . "'");
    if ($existing) {
        Response::badRequest('Email already registered');
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
    // Create user record
    $data = [
        'username' => $username,
        'email' => $email,
        'password' => $hashedPassword,
        'full_name' => $full_name,
        'role' => 'staff', // Default role for new registrations
        'is_active' => 1
    ];
    
    $result = $db->insert('users', $data);
    
    if ($result['success']) {
        $user = $db->getOne("SELECT id, username, email, full_name, role FROM users WHERE id = " . $result['id']);
        Response::success($user, 'User registered successfully', 201);
    } else {
        Response::serverError('Failed to create user');
    }
}

/**
 * Check authentication status
 */
function handleCheckAuth() {
    if (!isset($_SESSION['user_id'])) {
        Response::error('Not authenticated', 401);
    }

    $userData = [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? null,
        'email' => $_SESSION['email'] ?? null,
        'full_name' => $_SESSION['full_name'] ?? null,
        'role' => $_SESSION['role'] ?? null
    ];

    Response::success($userData, 'User authenticated');
}

/**
 * Handle logout
 */
function handleLogout() {
    $_SESSION = [];
    session_destroy();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    Response::success(['redirected' => true], 'Logout successful');
}

?>
