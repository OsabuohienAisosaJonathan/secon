<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected to database.<br>";

    // Add plain_password column to users table
    echo "Updating Users table...<br>";
    $stmt = $db->query("SHOW COLUMNS FROM users LIKE 'plain_password'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE users ADD COLUMN plain_password VARCHAR(255) DEFAULT NULL AFTER password");
        echo "- Added 'plain_password' column.<br>";
    } else {
        echo "- 'plain_password' column already exists.<br>";
    }

    echo "<h3 style='color:green;'>Migration Completed Successfully.</h3>";

} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>";
}
?>
