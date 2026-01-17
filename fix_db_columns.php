<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected to database.<br>";

    // 1. Fix Users Table (Add username and plain_password)
    echo "Checking Users table...<br>";
    
    // Check username
    $stmt = $db->query("SHOW COLUMNS FROM users LIKE 'username'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE users ADD COLUMN username VARCHAR(255) UNIQUE AFTER email");
        echo "<span style='color:green;'>- Added 'username' column.</span><br>";
    } else {
        echo "- 'username' column exists.<br>";
    }

    // Check plain_password
    $stmt = $db->query("SHOW COLUMNS FROM users LIKE 'plain_password'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE users ADD COLUMN plain_password VARCHAR(255) DEFAULT NULL AFTER password");
        echo "<span style='color:green;'>- Added 'plain_password' column.</span><br>";
    } else {
        echo "- 'plain_password' column exists.<br>";
    }

    // Update Role Enum just in case
    try {
        $db->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'applicant', 'school_admin') DEFAULT 'applicant'");
        echo "- 'role' ENUM updated/verified.<br>";
    } catch (Exception $e) {
        echo "- Role update skipped (might be same).<br>";
    }

    // 2. Fix Schools Table (Add user_id)
    echo "<br>Checking Schools table...<br>";
    $stmt = $db->query("SHOW COLUMNS FROM schools LIKE 'user_id'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE schools ADD COLUMN user_id INT AFTER id");
        echo "<span style='color:green;'>- Added 'user_id' column.</span><br>";
    } else {
        echo "- 'user_id' column exists.<br>";
    }

    echo "<h3 style='color:green;'>Database structure fixed successfully!</h3>";

} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>";
}
?>
