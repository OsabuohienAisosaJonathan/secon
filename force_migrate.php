<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Attempt adding columns again with explicit error suppression for duplicates
    try {
        $db->exec("ALTER TABLE schools ADD COLUMN cutoff_mark DECIMAL(5,2) DEFAULT 0.00");
        echo "Column 'cutoff_mark' added.\n";
    } catch(Exception $e) { echo "cutoff_mark: " . $e->getMessage() . "\n"; }

    try {
        $db->exec("ALTER TABLE schools ADD COLUMN requirements TEXT");
        echo "Column 'requirements' added.\n";
    } catch(Exception $e) { echo "requirements: " . $e->getMessage() . "\n"; }

    echo "Schema update attempted.\n";

} catch (Exception $e) {
    echo "Fatal Error: " . $e->getMessage();
}
