<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Debug Test<br>";

// Test individual includes
try {
    echo "Testing config.php...<br>";
    require_once 'config.php';
    echo "✓ Config loaded<br>";
} catch (Exception $e) {
    echo "✗ Config failed: " . $e->getMessage() . "<br>";
}

try {
    echo "Testing database.php...<br>";
    require_once 'database.php';
    echo "✓ Database class loaded<br>";
} catch (Exception $e) {
    echo "✗ Database failed: " . $e->getMessage() . "<br>";
}

try {
    echo "Testing database connection...<br>";
    $db = Database::getInstance();
    $conn = $db->getConnection();
    echo "✓ Database connection successful<br>";
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "<br>";
}

// Test other required files
$required_files = ['jwt.php', 'response.php', 'middleware.php'];
foreach ($required_files as $file) {
    try {
        echo "Testing $file...<br>";
        require_once $file;
        echo "✓ $file loaded<br>";
    } catch (Exception $e) {
        echo "✗ $file failed: " . $e->getMessage() . "<br>";
    }
}

echo "Debug completed!";
?>
