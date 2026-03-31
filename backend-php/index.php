<?php
/**
 * KIMBUSA Backend API Entry Point
 */

require_once 'config.php';
require_once 'database.php';
require_once 'jwt.php';
require_once 'response.php';
require_once 'middleware.php';

// Include route files
require_once 'routes/auth.php';
require_once 'routes/members.php';
require_once 'routes/events.php';
require_once 'routes/leadership.php';
require_once 'routes/contact.php';
require_once 'routes/constitution.php';

// Apply global middleware
cors();
rateLimit();

// Create logs directory if it doesn't exist
if (!file_exists(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0755, true);
}

// Create uploads directory if it doesn't exist
if (!file_exists(__DIR__ . '/' . UPLOAD_PATH)) {
    mkdir(__DIR__ . '/' . UPLOAD_PATH, 0755, true);
}

// Handle requests
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove query string from URI
$requestUri = strtok($requestUri, '?');

// Default response for root API endpoint
if ($requestUri === '/backend-php/' || $requestUri === '/backend-php/index.php') {
    jsonResponse([
        'message' => 'KIMBUSA Backend API is running',
        'version' => API_VERSION,
        'timestamp' => date('Y-m-d H:i:s'),
        'endpoints' => [
            'POST /api/auth/login' => 'User login',
            'POST /api/auth/register' => 'User registration',
            'GET /api/members' => 'Get members list',
            'GET /api/events' => 'Get events list'
        ]
    ]);
    exit;
}

// Route the request
switch ($requestUri) {
    // Authentication routes
    case '/api/auth/register':
        if ($requestMethod === 'POST') {
            handleRegister();
        }
        break;
    
    case '/api/auth/login':
        if ($requestMethod === 'POST') {
            handleLogin();
        }
        break;
    
    case '/api/auth/me':
        if ($requestMethod === 'GET') {
            auth();
            handleGetProfile();
        }
        break;
    
    case '/api/auth/profile':
        if ($requestMethod === 'PUT') {
            auth();
            handleUpdateProfile();
        }
        break;
    
    case '/api/auth/logout':
        if ($requestMethod === 'POST') {
            auth();
            handleLogout();
        }
        break;
    
    // Member routes
    case '/api/members':
        if ($requestMethod === 'GET') {
            auth();
            executiveOrAdmin();
            handleGetMembers();
        }
        break;
    
    case '/api/members/stats':
        if ($requestMethod === 'GET') {
            auth();
            executiveOrAdmin();
            handleGetMemberStats();
        }
        break;
    
    // Event routes
    case '/api/events':
        if ($requestMethod === 'GET') {
            handleGetEvents();
        } elseif ($requestMethod === 'POST') {
            auth();
            executiveOrAdmin();
            handleCreateEvent();
        }
        break;
    
    case '/api/events/upcoming':
        if ($requestMethod === 'GET') {
            handleGetUpcomingEvents();
        }
        break;
    
    // Leadership routes
    case '/api/leadership':
        if ($requestMethod === 'GET') {
            handleGetLeadership();
        }
        break;
    
    case '/api/leadership/current':
        if ($requestMethod === 'GET') {
            handleGetCurrentLeadership();
        }
        break;
    
    // Contact routes
    case '/api/contact':
        if ($requestMethod === 'POST') {
            handleContact();
        }
        break;
    
    case '/api/contact/newsletter':
        if ($requestMethod === 'POST') {
            handleNewsletter();
        }
        break;
    
    case '/api/contact/info':
        if ($requestMethod === 'GET') {
            handleGetContactInfo();
        }
        break;
    
    // Constitution routes
    case '/api/constitution':
        if ($requestMethod === 'GET') {
            handleGetConstitution();
        }
        break;
    
    case '/api/constitution/chapters':
        if ($requestMethod === 'GET') {
            handleGetConstitutionChapters();
        }
        break;
    
    // Health check
    case '/api/health':
        handleHealthCheck();
        break;
    
    default:
        // Handle dynamic routes with parameters
        if (preg_match('/api/events\/(\d+)/', $requestUri, $matches)) {
            $eventId = $matches[1];
            if ($requestMethod === 'GET') {
                handleGetEvent($eventId);
            } elseif ($requestMethod === 'PUT') {
                auth();
                handleUpdateEvent($eventId);
            } elseif ($requestMethod === 'DELETE') {
                auth();
                handleDeleteEvent($eventId);
            } elseif ($requestMethod === 'POST' && strpos($requestUri, '/register') !== false) {
                auth();
                handleRegisterForEvent($eventId);
            } elseif ($requestMethod === 'DELETE' && strpos($requestUri, '/unregister') !== false) {
                auth();
                handleUnregisterFromEvent($eventId);
            }
        }
        break;
}

// If no route matched
Response::notFound('Route not found');

/**
 * Health check endpoint
 */
function handleHealthCheck() {
    Response::success([
        'status' => 'OK',
        'message' => 'KIMBUSA Backend API is running',
        'timestamp' => date('c'),
        'environment' => 'development',
        'version' => API_VERSION
    ]);
}
?>
