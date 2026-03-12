<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Checking 'schools' table columns...\n";

    $stmt = $db->query("DESCRIBE schools");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // 1. user_id
    if (!in_array('user_id', $columns)) {
        echo "Adding user_id...\n";
        $db->exec("ALTER TABLE schools ADD COLUMN user_id INT DEFAULT NULL AFTER id");
        // Add FK if not exists (harder to check, blindly adding might error if constraint name exists, but let's try)
        try {
            $db->exec("ALTER TABLE schools ADD CONSTRAINT fk_school_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL");
        } catch (Exception $e) { echo "FK constraint might already exist.\n"; }
    } else {
        echo "user_id exists.\n";
    }

    // 2. logo
    if (!in_array('logo', $columns)) {
        echo "Adding logo...\n";
        $db->exec("ALTER TABLE schools ADD COLUMN logo VARCHAR(255) DEFAULT NULL");
    } else {
        echo "logo exists.\n";
    }

    // 3. requirements
    if (!in_array('requirements', $columns)) {
        echo "Adding requirements...\n";
        $db->exec("ALTER TABLE schools ADD COLUMN requirements TEXT");
    } else {
        echo "requirements exists.\n";
    }

    // 4. cutoff_mark
    if (!in_array('cutoff_mark', $columns)) {
        echo "Adding cutoff_mark...\n";
        $db->exec("ALTER TABLE schools ADD COLUMN cutoff_mark INT DEFAULT 0");
    } else {
        echo "cutoff_mark exists.\n";
    }

    echo "Done.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
