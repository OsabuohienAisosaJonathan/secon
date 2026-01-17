<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected to database.<br>";

    // Add status column to schools table
    echo "Checking Schools table for 'status' column...<br>";
    $stmt = $db->query("SHOW COLUMNS FROM schools LIKE 'status'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE schools ADD COLUMN status ENUM('active', 'suspended') DEFAULT 'active' AFTER name");
        echo "<span style='color:green;'>- Added 'status' column successfully.</span><br>";
    } else {
        echo "- 'status' column already exists.<br>";
    }

    echo "<h3 style='color:green;'>Fix Completed. Please try Suspending/Deleting again.</h3>";

} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>";
}
?>
