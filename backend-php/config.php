<?php
/**
 * KIMBUSA Backend Configuration
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'kimbusa');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Security Configuration
define('JWT_SECRET', 'your_super_secret_jwt_key_here_change_in_production');
define('JWT_EXPIRE', '7d');
define('SALT', 'kimbusa_salt_2024');

// Email Configuration
define('EMAIL_HOST', 'smtp.gmail.com');
define('EMAIL_PORT', 587);
define('EMAIL_USER', 'your_email@gmail.com');
define('EMAIL_PASS', 'your_app_password');
define('EMAIL_FROM', 'noreply@kimbusa.org');

// Application Configuration
define('APP_NAME', 'KIMBUSA');
define('APP_URL', 'http://localhost/kimbusa-backend');
define('API_VERSION', 'v1');
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// CORS Configuration
define('ALLOWED_ORIGINS', '*');

// Rate Limiting
define('RATE_LIMIT_WINDOW', 900); // 15 minutes
define('RATE_LIMIT_MAX', 100);

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// Timezone
date_default_timezone_set('Africa/Kampala');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');
?>
