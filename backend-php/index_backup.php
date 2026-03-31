<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple API response
header('Content-Type: application/json');
echo json_encode([
    'message' => 'KIMBUSA Backend API is running',
    'status' => 'OK',
    'timestamp' => date('Y-m-d H:i:s')
]);
?>
