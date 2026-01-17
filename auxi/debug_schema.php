<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    echo "--- Applicants Table Columns ---\n";
    $stmt = $db->query("DESCRIBE applicants");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    print_r($columns);

    echo "\n--- Results Table Columns ---\n";
    $stmt = $db->query("DESCRIBE results");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    print_r($columns);

    // Force Attempt Add
    if (!in_array('passport_photo', $columns)) {
        echo "\nAttempting to add passport_photo...\n";
        $db->exec("ALTER TABLE applicants ADD COLUMN passport_photo VARCHAR(255) DEFAULT NULL");
        echo "Done.\n";
    }

    // Force Attempt Add Result Doc
    $stmt = $db->query("DESCRIBE results");
    $rColumns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('result_document', $rColumns)) {
         echo "\nAttempting to add result_document...\n";
         $db->exec("ALTER TABLE results ADD COLUMN result_document VARCHAR(255) DEFAULT NULL");
         echo "Done.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
