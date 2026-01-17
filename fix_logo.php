<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected to database.<br>";

    // Check if column exists
    $stmt = $db->query("SHOW COLUMNS FROM schools LIKE 'logo'");
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE schools ADD COLUMN logo VARCHAR(255) DEFAULT NULL";
        $db->exec($sql);
        echo "<h3 style='color:green;'>Success: 'logo' column added to 'schools' table.</h3>";
    } else {
        echo "<h3 style='color:blue;'>Info: 'logo' column already exists.</h3>";
    }

} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>";
}
?>
