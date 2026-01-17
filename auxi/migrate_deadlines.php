<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    // Add application_deadline column
    try {
        $db->exec("ALTER TABLE schools ADD COLUMN application_deadline DATETIME DEFAULT NULL");
        echo "Added application_deadline column.\n";
    } catch (PDOException $e) {
        echo "application_deadline column might already exist (Error: " . $e->getMessage() . ")\n";
    }

    echo "Migration completed.\n";

} catch (Exception $e) {
    echo "Migration Failed: " . $e->getMessage() . "\n";
}
