<?php
/**
 * API Response Handler
 */

class Response {
    /**
     * Send success response
     */
    public static function success($data = null, $message = 'Success', $statusCode = 200) {
        self::send([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    /**
     * Send error response
     */
    public static function error($message = 'Error', $statusCode = 400, $errors = []) {
        self::send([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }

    /**
     * Send unauthorized response
     */
    public static function unauthorized($message = 'Unauthorized') {
        self::send([
            'success' => false,
            'message' => $message
        ], 401);
    }

    /**
     * Send forbidden response
     */
    public static function forbidden($message = 'Forbidden') {
        self::send([
            'success' => false,
            'message' => $message
        ], 403);
    }

    /**
     * Send not found response
     */
    public static function notFound($message = 'Not Found') {
        self::send([
            'success' => false,
            'message' => $message
        ], 404);
    }

    /**
     * Send server error response
     */
    public static function serverError($message = 'Internal Server Error') {
        self::send([
            'success' => false,
            'message' => $message
        ], 500);
    }

    /**
     * Send JSON response
     */
    private static function send($data, $statusCode) {
        // Clear output buffer
        if (ob_get_level()) {
            ob_clean();
        }

        // Set headers
        header_remove();
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: ' . ALLOWED_ORIGINS);
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        header('Access-Control-Allow-Credentials: true');
        header('X-Powered-By: KIMBUSA-API/' . API_VERSION);
        
        // Set status code
        http_response_code($statusCode);

        // Send response
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Send validation errors
     */
    public static function validationErrors($errors) {
        self::error('Validation Error', 400, $errors);
    }

    /**
     * Send paginated response
     */
    public static function paginated($data, $page, $limit, $total, $message = 'Success') {
        $pages = ceil($total / $limit);
        
        self::send([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'pagination' => [
                'page' => (int)$page,
                'limit' => (int)$limit,
                'total' => (int)$total,
                'pages' => (int)$pages
            ]
        ], 200);
    }
}
?>
