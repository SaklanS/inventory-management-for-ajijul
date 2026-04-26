<?php
/**
 * Categories API Endpoint
 * Handles category CRUD operations
 */

header('Content-Type: application/json');

// Start session
session_start();

require_once '../../includes/config.php';
require_once '../../includes/Response.php';
require_once '../../includes/Database.php';
require_once '../../includes/Auth.php';

// Check authentication
Auth::requireAuth();

$db = new Database($conn);
$method = $_SERVER['REQUEST_METHOD'];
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
                Response::badRequest('Category ID is required');
            }
            
            $category = $db->getOne("SELECT * FROM categories WHERE id = $id");
            
            if (!$category) {
                Response::notFound('Category');
            }
            
            Response::success($category, 'Category retrieved successfully');
            break;
            
        case 'list':
        default:
            $categories = $db->getAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY category_name ASC");
            Response::success($categories, 'Categories retrieved successfully');
            break;
    }
}

/**
 * Handle POST request
 */
function handlePostRequest($db) {
    $input = getJsonInput();
    
    if (empty($input['category_name'])) {
        Response::badRequest("Field 'category_name' is required");
    }
    
    // Check if category already exists
    $existing = $db->getOne("SELECT id FROM categories WHERE category_name = '" . $conn->real_escape_string($input['category_name']) . "'");
    if ($existing) {
        Response::badRequest('Category already exists');
    }
    
    $data = [
        'category_name' => $input['category_name'],
        'description' => $input['description'] ?? null,
        'is_active' => 1
    ];
    
    $result = $db->insert('categories', $data);
    
    if ($result['success']) {
        $category = $db->getOne("SELECT * FROM categories WHERE id = " . $result['id']);
        Response::success($category, 'Category created successfully', 201);
    } else {
        Response::serverError($result['error']);
    }
}

/**
 * Handle PUT request
 */
function handlePutRequest($db, $id) {
    if ($id <= 0) {
        Response::badRequest('Category ID is required');
    }
    
    $category = $db->getOne("SELECT * FROM categories WHERE id = $id");
    if (!$category) {
        Response::notFound('Category');
    }
    
    $input = getJsonInput();
    
    $data = [];
    if (isset($input['category_name'])) $data['category_name'] = $input['category_name'];
    if (isset($input['description'])) $data['description'] = $input['description'];
    
    if (empty($data)) {
        Response::badRequest('No fields to update');
    }
    
    $result = $db->update('categories', $data, ['id' => $id]);
    
    if ($result['success']) {
        $updated = $db->getOne("SELECT * FROM categories WHERE id = $id");
        Response::success($updated, 'Category updated successfully');
    } else {
        Response::serverError($result['error']);
    }
}

/**
 * Handle DELETE request
 */
function handleDeleteRequest($db, $id) {
    if ($id <= 0) {
        Response::badRequest('Category ID is required');
    }
    
    $category = $db->getOne("SELECT * FROM categories WHERE id = $id");
    if (!$category) {
        Response::notFound('Category');
    }
    
    $result = $db->update('categories', ['is_active' => 0], ['id' => $id]);
    
    if ($result['success']) {
        Response::success(['id' => $id], 'Category deleted successfully');
    } else {
        Response::serverError($result['error']);
    }
}

?>
