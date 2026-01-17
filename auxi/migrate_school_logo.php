<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected.\n";

    // Check for logo column
    $stmt = $db->query("SHOW COLUMNS FROM schools LIKE 'logo'");
    if ($stmt->rowCount() == 0) {
        echo "Adding 'logo' column to 'schools' table...\n";
        $db->exec("ALTER TABLE schools ADD COLUMN logo VARCHAR(255) DEFAULT NULL");
        echo "Column added successfully.\n";
    } else {
        echo "'logo' column already exists.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
