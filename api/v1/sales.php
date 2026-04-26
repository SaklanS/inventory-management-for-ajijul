<?php
/**
 * Sales API Endpoint
 * Handles sales CRUD operations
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
                Response::badRequest('Sale ID is required');
            }
            
            $sql = "SELECT s.*, p.name as product_name, u.username 
                    FROM sales s
                    LEFT JOIN products p ON s.product_id = p.id
                    LEFT JOIN users u ON s.created_by = u.id
                    WHERE s.id = $id";
            $sale = $db->getOne($sql);
            
            if (!$sale) {
                Response::notFound('Sale');
            }
            
            Response::success($sale, 'Sale retrieved successfully');
            break;
            
        case 'list':
        default:
            $page = getParam('page', 1, 'int');
            $limit = getParam('limit', 10, 'int');
            $date_from = getParam('date_from', '');
            $date_to = getParam('date_to', '');
            
            $page = max(1, $page);
            $limit = min($limit, 100);
            $offset = ($page - 1) * $limit;
            
            $where = "WHERE 1=1";
            
            if (!empty($date_from)) {
                $where .= " AND DATE(s.sale_date) >= '$date_from'";
            }
            if (!empty($date_to)) {
                $where .= " AND DATE(s.sale_date) <= '$date_to'";
            }
            
            $count_sql = "SELECT COUNT(*) as count FROM sales s $where";
            $count_result = $db->getOne($count_sql);
            $total = $count_result['count'] ?? 0;
            
            $sql = "SELECT s.*, p.name as product_name, u.username 
                    FROM sales s
                    LEFT JOIN products p ON s.product_id = p.id
                    LEFT JOIN users u ON s.created_by = u.id
                    $where
                    ORDER BY s.sale_date DESC
                    LIMIT $limit OFFSET $offset";
            $sales = $db->getAll($sql);
            
            Response::paginated($sales, $total, $page, $limit, 'Sales retrieved successfully');
            break;
    }
}

/**
 * Handle POST request
 */
function handlePostRequest($db) {
    $input = getJsonInput();
    
    // Validate required fields
    $required = ['product_id', 'quantity', 'unit_price', 'total_price'];
    foreach($required as $field) {
        if (!isset($input[$field]) || $input[$field] === '') {
            Response::badRequest("Field '$field' is required");
        }
    }
    
    // Check if product exists
    $product = $db->getOne("SELECT * FROM products WHERE id = " . intval($input['product_id']));
    if (!$product) {
        Response::notFound('Product');
    }
    
    // Check stock availability
    $quantity = intval($input['quantity']);
    if ($product['quantity'] < $quantity) {
        Response::badRequest('Insufficient stock available');
    }
    
    $data = [
        'product_id' => intval($input['product_id']),
        'quantity' => $quantity,
        'unit_price' => floatval($input['unit_price']),
        'total_price' => floatval($input['total_price']),
        'created_by' => Auth::getUserId(),
        'notes' => $input['notes'] ?? null
    ];
    
    // Insert sale
    $result = $db->insert('sales', $data);
    
    if ($result['success']) {
        // Update product quantity
        $new_quantity = $product['quantity'] - $quantity;
        $db->update('products', ['quantity' => $new_quantity], ['id' => intval($input['product_id'])]);
        
        // Record stock movement
        $userId = Auth::getUserId();
        $db->insert('stock_movements', [
            'product_id' => intval($input['product_id']),
            'movement_type' => 'out',
            'quantity' => $quantity,
            'reference_type' => 'sales',
            'reference_id' => $result['id'],
            'created_by' => $userId,
            'notes' => 'Sale transaction'
        ]);
        
        $sale = $db->getOne("SELECT * FROM sales WHERE id = " . $result['id']);
        Response::success($sale, 'Sale recorded successfully', 201);
    } else {
        Response::serverError($result['error']);
    }
}

/**
 * Handle PUT request
 */
function handlePutRequest($db, $id) {
    if ($id <= 0) {
        Response::badRequest('Sale ID is required');
    }
    
    $sale = $db->getOne("SELECT * FROM sales WHERE id = $id");
    if (!$sale) {
        Response::notFound('Sale');
    }
    
    $input = getJsonInput();
    
    $data = [];
    if (isset($input['quantity'])) $data['quantity'] = intval($input['quantity']);
    if (isset($input['unit_price'])) $data['unit_price'] = floatval($input['unit_price']);
    if (isset($input['total_price'])) $data['total_price'] = floatval($input['total_price']);
    if (isset($input['notes'])) $data['notes'] = $input['notes'];
    
    if (empty($data)) {
        Response::badRequest('No fields to update');
    }
    
    $result = $db->update('sales', $data, ['id' => $id]);
    
    if ($result['success']) {
        $updated = $db->getOne("SELECT * FROM sales WHERE id = $id");
        Response::success($updated, 'Sale updated successfully');
    } else {
        Response::serverError($result['error']);
    }
}

/**
 * Handle DELETE request
 */
function handleDeleteRequest($db, $id) {
    if ($id <= 0) {
        Response::badRequest('Sale ID is required');
    }
    
    $sale = $db->getOne("SELECT * FROM sales WHERE id = $id");
    if (!$sale) {
        Response::notFound('Sale');
    }
    
    // Soft delete
    $result = $db->delete('sales', ['id' => $id]);
    
    if ($result['success']) {
        Response::success(['id' => $id], 'Sale deleted successfully');
    } else {
        Response::serverError($result['error']);
    }
}

?>
