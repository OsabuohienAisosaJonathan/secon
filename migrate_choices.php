<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    // Add choice_level column
    try {
        $db->exec("ALTER TABLE applications ADD COLUMN choice_level ENUM('1', '2') NOT NULL DEFAULT '1'");
        echo "Added choice_level column.\n";
    } catch (PDOException $e) {
        echo "choice_level column might already exist (Error: " . $e->getMessage() . ")\n";
    }

    echo "Migration completed.\n";

} catch (Exception $e) {
    echo "Migration Failed: " . $e->getMessage() . "\n";
}
