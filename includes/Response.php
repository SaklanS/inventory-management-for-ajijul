<?php
/**
 * Response Handler Class
 * Handles all API responses
 */

class Response {
    
    public static function success($data, $message = 'Success', $code = 200) {
        http_response_code($code);
        echo json_encode([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ]);
        exit;
    }
    
    public static function error($message = 'Error', $code = 400, $data = null) {
        http_response_code($code);
        echo json_encode([
            'status' => 'error',
            'message' => $message,
            'data' => $data
        ]);
        exit;
    }
    
    public static function paginated($items, $total, $page, $limit, $message = 'Data retrieved successfully') {
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'message' => $message,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ],
            'data' => $items
        ]);
        exit;
    }
    
    public static function notFound($resource = 'Resource') {
        self::error($resource . ' not found', 404);
    }
    
    public static function unauthorized() {
        self::error('Unauthorized', 401);
    }
    
    public static function badRequest($message = 'Bad request') {
        self::error($message, 400);
    }
    
    public static function serverError($message = 'Internal server error') {
        self::error($message, 500);
    }
}

?>
