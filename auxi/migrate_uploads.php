<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    // Add passport_photo to applicants table
    $check = $db->query("SHOW COLUMNS FROM applicants LIKE 'passport_photo'");
    if ($check->rowCount() == 0) {
        $db->exec("ALTER TABLE applicants ADD COLUMN passport_photo VARCHAR(255) DEFAULT NULL");
        echo "Added passport_photo column to applicants table.\n";
    } else {
        echo "passport_photo column already exists in applicants table.\n";
    }

    // Add result_document to results table
    $check = $db->query("SHOW COLUMNS FROM results LIKE 'result_document'");
    if ($check->rowCount() == 0) {
        $db->exec("ALTER TABLE results ADD COLUMN result_document VARCHAR(255) DEFAULT NULL");
        echo "Added result_document column to results table.\n";
    } else {
        echo "result_document column already exists in results table.\n";
    }

    echo "Migration completed successfully.";

} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage();
}
?>
