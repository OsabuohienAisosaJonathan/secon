<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected to database.<br>";

    // Add status column to schools table
    echo "Updating Schools table...<br>";
    $stmt = $db->query("SHOW COLUMNS FROM schools LIKE 'status'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE schools ADD COLUMN status ENUM('active', 'suspended') DEFAULT 'active' AFTER name");
        echo "- Added 'status' column.<br>";
    } else {
        echo "- 'status' column already exists.<br>";
    }

    echo "<h3 style='color:green;'>Migration Completed Successfully.</h3>";

} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>";
}
?>
