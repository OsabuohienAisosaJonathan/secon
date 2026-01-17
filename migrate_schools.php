<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    // Add cutoff_mark column
    try {
        $db->exec("ALTER TABLE schools ADD COLUMN cutoff_mark DECIMAL(5,2) DEFAULT 0.00");
        echo "Added cutoff_mark column.\n";
    } catch (PDOException $e) {
        echo "cutoff_mark column might already exist (Error: " . $e->getMessage() . ")\n";
    }

    // Add requirements column
    try {
        $db->exec("ALTER TABLE schools ADD COLUMN requirements TEXT");
        echo "Added requirements column.\n";
    } catch (PDOException $e) {
        echo "requirements column might already exist (Error: " . $e->getMessage() . ")\n";
    }

    // Update Default Capacity
    try {
        $db->exec("ALTER TABLE schools MODIFY capacity INT NOT NULL DEFAULT 100");
        $db->exec("UPDATE schools SET capacity = 100 WHERE capacity = 50"); // Update existing defaults
        echo "Updated default capacity to 100.\n";
    } catch (PDOException $e) {
        echo "Failed to update capacity default (Error: " . $e->getMessage() . ")\n";
    }

    echo "Migration completed.\n";

} catch (Exception $e) {
    echo "Migration Failed: " . $e->getMessage() . "\n";
}
