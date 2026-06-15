<?php
// Simple database connection check without full Laravel bootstrap
// Usage: php scripts/check_db.php
$host = '127.0.0.1';
$db = 'kbm_app';
$user = 'root';
$pass = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    echo "Database connection OK\n";
    
    // Check if kelas table exists
    $result = $conn->query("SHOW TABLES LIKE 'kelas'");
    if ($result->rowCount() > 0) {
        echo "Kelas table exists\n";
        
        // Show columns
        $cols = $conn->query("DESCRIBE kelas");
        echo "\nColumns in kelas table:\n";
        while ($col = $cols->fetch(PDO::FETCH_ASSOC)) {
            echo "  - " . $col['Field'] . "\n";
        }
    } else {
        echo "Kelas table DOES NOT exist - need to run migrations\n";
    }
    
} catch (PDOException $e) {
    echo "Connection error: " . $e->getMessage() . "\n";
}
?>
