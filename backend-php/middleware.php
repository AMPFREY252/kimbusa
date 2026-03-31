<?php
/**
 * API Middleware Functions
 */

/**
 * CORS middleware
 */
function cors() {
    header('Access-Control-Allow-Origin: ' . ALLOWED_ORIGINS);
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');

    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

/**
 * Rate limiting middleware
 */
function rateLimit() {
    $ip = $_SERVER['REMOTE_ADDR'];
    $key = 'rate_limit_' . md5($ip);
    $window = RATE_LIMIT_WINDOW;
    $maxRequests = RATE_LIMIT_MAX;

    // Check if rate limiting file exists
    $rateFile = __DIR__ . '/logs/rate_limits.json';
    $rateData = [];
    
    if (file_exists($rateFile)) {
        $rateData = json_decode(file_get_contents($rateFile), true);
    }

    // Clean old entries
    $now = time();
    $rateData = array_filter($rateData, function($entry) use ($now, $window) {
        return $now - $entry['timestamp'] < $window;
    });

    // Count requests in window
    $recentRequests = array_filter($rateData, function($entry) use ($ip) {
        return $entry['ip'] === $ip;
    });

    if (count($recentRequests) >= $maxRequests) {
        Response::error('Too many requests. Please try again later.', 429);
    }

    // Add current request
    $rateData[] = [
        'ip' => $ip,
        'timestamp' => $now
    ];

    // Save rate data
    file_put_contents($rateFile, json_encode($rateData));

    return true;
}

/**
 * Authentication middleware
 */
function auth() {
    $token = JWT::getTokenFromHeader();
    
    if (!$token || !JWT::verify($token)) {
        Response::unauthorized('Invalid or missing authentication token');
    }

    $payload = JWT::getPayload($token);
    if (!$payload || !isset($payload['id'])) {
        Response::unauthorized('Invalid token payload');
    }

    // Add user data to request
    $_REQUEST['user_id'] = $payload['id'];
    $_REQUEST['user_role'] = $payload['role'] ?? 'member';
    
    return true;
}

/**
 * Role-based authorization middleware
 */
function authorize($roles) {
    if (!isset($_REQUEST['user_role'])) {
        Response::unauthorized('User role not found');
    }

    $userRole = $_REQUEST['user_role'];
    
    if (!in_array($userRole, $roles)) {
        Response::forbidden('Insufficient permissions');
    }

    return true;
}

/**
 * Executive or Admin authorization
 */
function executiveOrAdmin() {
    return authorize(['executive', 'admin']);
}

/**
 * Admin only authorization
 */
function adminOnly() {
    return authorize(['admin']);
}

/**
 * Input validation middleware
 */
function validateInput($rules) {
    $errors = [];
    
    foreach ($rules as $field => $rule) {
        $value = $_REQUEST[$field] ?? null;
        
        if (isset($rule['required']) && $rule['required'] && empty($value)) {
            $errors[$field] = $rule['message'] ?? ucfirst($field) . ' is required';
            continue;
        }
        
        if (!empty($value)) {
            // Type validation
            if (isset($rule['type'])) {
                switch ($rule['type']) {
                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field] = $rule['message'] ?? 'Invalid email format';
                        }
                        break;
                    case 'phone':
                        if (!preg_match('/^\+256\d{9}$/', $value)) {
                            $errors[$field] = $rule['message'] ?? 'Invalid phone number format';
                        }
                        break;
                    case 'date':
                        if (!DateTime::createFromFormat('Y-m-d', $value)) {
                            $errors[$field] = $rule['message'] ?? 'Invalid date format';
                        }
                        break;
                    case 'time':
                        if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $value)) {
                            $errors[$field] = $rule['message'] ?? 'Invalid time format';
                        }
                        break;
                }
            }
            
            // Length validation
            if (isset($rule['min']) && strlen($value) < $rule['min']) {
                $errors[$field] = $rule['message'] ?? ucfirst($field) . ' must be at least ' . $rule['min'] . ' characters';
            }
            
            if (isset($rule['max']) && strlen($value) > $rule['max']) {
                $errors[$field] = $rule['message'] ?? ucfirst($field) . ' must not exceed ' . $rule['max'] . ' characters';
            }
            
            // Enum validation
            if (isset($rule['enum']) && !in_array($value, $rule['enum'])) {
                $errors[$field] = $rule['message'] ?? 'Invalid ' . $field . ' value';
            }
        }
    }
    
    if (!empty($errors)) {
        Response::validationErrors($errors);
    }
    
    return true;
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Get all headers (including Authorization)
 */
if (!function_exists('getallheaders')) {
    function getallheaders() {
        $headers = [];
        
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) == 'HTTP_') {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5))))] = $value;
            } elseif ($name == 'CONTENT_TYPE') {
                $headers['Content-Type'] = $value;
            } elseif ($name == 'CONTENT_LENGTH') {
                $headers['Content-Length'] = $value;
            }
        }
        
        return $headers;
    }
}
?>
