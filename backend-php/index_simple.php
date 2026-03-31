<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Backend API Test<br>";

try {
    require_once 'config.php';
    echo "Config loaded<br>";
    
    require_once 'database.php';
    echo "Database class loaded<br>";
    
    $db = Database::getInstance();
    echo "Database instance created<br>";
    
    echo "Backend API is working!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
