<?php
// Test Laravel application bootstrap and database
// Usage: php scripts/test_app.php
try {
    $basePath = dirname(__DIR__);
    require $basePath . '/vendor/autoload.php';
    
    $app = require_once $basePath . '/bootstrap/app.php';
    
    echo "✓ Application bootstrap successful\n";
    
    $db = $app['db'];
    $conn = $db->connection();
    
    echo "✓ Database connection successful\n";
    
    // Check if kelas table exists
    $tables = $conn->select("SHOW TABLES LIKE 'kelas'");
    if ($tables) {
        echo "✓ Kelas table exists\n";
        
        // Check columns
        $columns = $conn->select("DESCRIBE kelas");
        echo "\nKelas table columns:\n";
        foreach ($columns as $col) {
            echo "  - " . $col->Field . " (" . $col->Type . ")\n";
        }
    } else {
        echo "✗ Kelas table does NOT exist - migration needed\n";
    }
    
    // Run migrations
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    echo "\nRunning migrations...\n";
    $status = $kernel->call('migrate');
    echo "Migration result code: " . $status . "\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n";
}
?>
