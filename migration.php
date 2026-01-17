<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    $sql = file_get_contents('schema.sql');
    
    // Split SQL by semicolon so we can execute statement by statement if needed, 
    // but usually exec() can handle multiple statements if configured.
    // However, PDO sometimes treats multiple statements cautiously.
    // Let's try executing standard statements.
    
    $db->exec($sql);
    
    echo "Database migration completed successfully.\n";
    
} catch (Exception $e) {
    echo "Migration Failed: " . $e->getMessage() . "\n";
}
