<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected to database.<br>";

    // 1. Update Users Table: Add username and modify role enum
    echo "Updating Users table...<br>";
    
    // Check for username column
    $stmt = $db->query("SHOW COLUMNS FROM users LIKE 'username'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE users ADD COLUMN username VARCHAR(255) UNIQUE AFTER email");
        echo "- Added 'username' column.<br>";
    } else {
        echo "- 'username' column already exists.<br>";
    }

    // Update Role Enum
    // Note: modifying ENUM in MySQL can be tricky. We'll use a safe approach or just alter it.
    // Ideally: ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'applicant', 'school_admin') DEFAULT 'applicant';
    try {
        $db->exec("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'applicant', 'school_admin') DEFAULT 'applicant'");
        echo "- Updated 'role' ENUM.<br>";
    } catch (PDOException $e) {
        // If it fails, it might be strictly typed or data conflict, but usually safe for adding value
        echo "- Role update warning: " . $e->getMessage() . "<br>";
    }

    // 2. Update Schools Table: Add user_id foreign key
    echo "Updating Schools table...<br>";
    $stmt = $db->query("SHOW COLUMNS FROM schools LIKE 'user_id'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE schools ADD COLUMN user_id INT AFTER id");
        // Add FK constraint if desired, but might be optional for now to avoid strict dependency issues during migration
        // $db->exec("ALTER TABLE schools ADD CONSTRAINT fk_school_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL");
        echo "- Added 'user_id' column.<br>";
    } else {
        echo "- 'user_id' column already exists.<br>";
    }
    
    // 3. Make email NULLABLE if we want schools to only use username? 
    // For now, we'll auto-generate a dummy email like school_ID@system.com
    $db->exec("ALTER TABLE users MODIFY COLUMN email VARCHAR(255) NULL");
    echo "- Made email nullable (optional).<br>";


    echo "<h3 style='color:green;'>Migration Completed Successfully.</h3>";

} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>";
}
?>
