<?php
/**
 * Products API Endpoint
 * Handles product CRUD operations
 */

// Set header for JSON
header('Content-Type: application/json');

// Start session
session_start();

// Include configuration and classes
require_once '../../includes/config.php';
require_once '../../includes/Response.php';
require_once '../../includes/Database.php';
require_once '../../includes/Auth.php';

// Check authentication
Auth::requireAuth();

// Initialize database
$db = new Database($conn);

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Get action from URL
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    switch($method) {
        case 'GET':
            handleGetRequest($db, $action, $id);
            break;
        case 'POST':
            handlePostRequest($db);
            break;
        case 'PUT':
            handlePutRequest($db, $id);
            break;
        case 'DELETE':
            handleDeleteRequest($db, $id);
            break;
        default:
            Response::error('Method not allowed', 405);
    }
} catch(Exception $e) {
    Response::serverError($e->getMessage());
}

/**
 * Handle GET requests
 */
function handleGetRequest($db, $action, $id) {
    switch($action) {
        case 'get':
            if ($id <= 0) {
                Response::badRequest('Product ID is required');
            }
            
            $sql = "SELECT p.*, c.category_name FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    WHERE p.id = $id";
            $product = $db->getOne($sql);
            
            if (!$product) {
                Response::notFound('Product');
            }
            
            Response::success($product, 'Product retrieved successfully');
            break;
            
        case 'list':
        default:
            $page = getParam('page', 1, 'int');
            $limit = getParam('limit', 10, 'int');
            $search = getParam('search', '');
            $category = getParam('category', 0, 'int');
            
            // Validate pagination
            $page = max(1, $page);
            $limit = min($limit, 100);
            $offset = ($page - 1) * $limit;
            
            // Build WHERE clause
            $where = "WHERE p.is_active = 1";
            
            if (!empty($search)) {
                $search = $conn->real_escape_string($search);
                $where .= " AND (p.name LIKE '%$search%' OR p.sku LIKE '%$search%')";
            }
            
            if ($category > 0) {
                $where .= " AND p.category_id = $category";
            }
            
            // Get total count
            $count_sql = "SELECT COUNT(*) as count FROM products p $where";
            $count_result = $db->getOne($count_sql);
            $total = $count_result['count'] ?? 0;
            
            // Get products
            $sql = "SELECT p.*, c.category_name FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    $where 
                    ORDER BY p.created_at DESC 
                    LIMIT $limit OFFSET $offset";
            $products = $db->getAll($sql);
            
            Response::paginated($products, $total, $page, $limit, 'Products retrieved successfully');
            break;
    }
}

/**
 * Handle POST request
 */
function handlePostRequest($db) {
    $input = getJsonInput();
    
    // Validate required fields
    $required = ['name', 'category_id', 'price', 'quantity'];
    foreach($required as $field) {
        if (empty($input[$field])) {
            Response::badRequest("Field '$field' is required");
        }
    }
    
    // Prepare data
    $data = [
        'name' => $input['name'],
        'category_id' => intval($input['category_id']),
        'description' => $input['description'] ?? null,
        'price' => floatval($input['price']),
        'quantity' => intval($input['quantity']),
        'sku' => $input['sku'] ?? null,
        'low_stock_threshold' => intval($input['low_stock_threshold'] ?? 10),
        'is_active' => 1
    ];
    
    // Insert product
    $result = $db->insert('products', $data);
    
    if ($result['success']) {
        $product = $db->getOne("SELECT * FROM products WHERE id = " . $result['id']);
        Response::success($product, 'Product created successfully', 201);
    } else {
        Response::serverError($result['error']);
    }
}

/**
 * Handle PUT request
 */
function handlePutRequest($db, $id) {
    if ($id <= 0) {
        Response::badRequest('Product ID is required');
    }
    
    // Check if product exists
    $product = $db->getOne("SELECT * FROM products WHERE id = $id");
    if (!$product) {
        Response::notFound('Product');
    }
    
    $input = getJsonInput();
    
    // Prepare data (only update provided fields)
    $data = [];
    
    if (isset($input['name'])) $data['name'] = $input['name'];
    if (isset($input['category_id'])) $data['category_id'] = intval($input['category_id']);
    if (isset($input['description'])) $data['description'] = $input['description'];
    if (isset($input['price'])) $data['price'] = floatval($input['price']);
    if (isset($input['quantity'])) $data['quantity'] = intval($input['quantity']);
    if (isset($input['sku'])) $data['sku'] = $input['sku'];
    if (isset($input['low_stock_threshold'])) $data['low_stock_threshold'] = intval($input['low_stock_threshold']);
    
    if (empty($data)) {
        Response::badRequest('No fields to update');
    }
    
    // Update product
    $result = $db->update('products', $data, ['id' => $id]);
    
    if ($result['success']) {
        $updated_product = $db->getOne("SELECT * FROM products WHERE id = $id");
        Response::success($updated_product, 'Product updated successfully');
    } else {
        Response::serverError($result['error']);
    }
}

/**
 * Handle DELETE request
 */
function handleDeleteRequest($db, $id) {
    if ($id <= 0) {
        Response::badRequest('Product ID is required');
    }
    
    // Check if product exists
    $product = $db->getOne("SELECT * FROM products WHERE id = $id");
    if (!$product) {
        Response::notFound('Product');
    }
    
    // Soft delete - mark as inactive
    $result = $db->update('products', ['is_active' => 0], ['id' => $id]);
    
    if ($result['success']) {
        Response::success(['id' => $id], 'Product deleted successfully');
    } else {
        Response::serverError($result['error']);
    }
}

?>
