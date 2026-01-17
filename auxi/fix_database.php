<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected successfully to database: " . 'secon_db' . "\n"; // Hardcoded name from Config check

    // 1. Check if 'applicants' table exists
    $checkTable = $db->query("SHOW TABLES LIKE 'applicants'");
    if ($checkTable->rowCount() == 0) {
        echo "Table 'applicants' does not exist. Creating it...\n";
        $sql = "CREATE TABLE applicants (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            date_of_birth DATE NOT NULL,
            address TEXT NOT NULL,
            state_of_origin VARCHAR(100) NOT NULL,
            lga VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            photo VARCHAR(255),
            passport_photo VARCHAR(255),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        $db->exec($sql);
        echo "Table 'applicants' created successfully.\n";
    } else {
        echo "Table 'applicants' exists.\n";
        
        // 2. Check for passport_photo column
        $checkCol = $db->query("SHOW COLUMNS FROM applicants LIKE 'passport_photo'");
        if ($checkCol->rowCount() == 0) {
            echo "Column 'passport_photo' missing. Adding it...\n";
            $db->exec("ALTER TABLE applicants ADD COLUMN passport_photo VARCHAR(255) DEFAULT NULL");
            echo "Column added.\n";
        } else {
            echo "Column 'passport_photo' already exists.\n";
        }
    }

    // 3. Check 'results' table and 'result_document'
    $checkTable = $db->query("SHOW TABLES LIKE 'results'");
    if ($checkTable->rowCount() == 0) {
         echo "Table 'results' does not exist. Creating it...\n";
         $sql = "CREATE TABLE results (
            id INT AUTO_INCREMENT PRIMARY KEY,
            applicant_id INT NOT NULL,
            score DECIMAL(5, 2) NOT NULL,
            exam_date DATE NOT NULL,
            result_document VARCHAR(255),
            FOREIGN KEY (applicant_id) REFERENCES applicants(id) ON DELETE CASCADE
        )";
        $db->exec($sql);
        echo "Table 'results' created successfully.\n";
    } else {
        echo "Table 'results' exists.\n";
         $checkCol = $db->query("SHOW COLUMNS FROM results LIKE 'result_document'");
        if ($checkCol->rowCount() == 0) {
             echo "Column 'result_document' missing. Adding it...\n";
             $db->exec("ALTER TABLE results ADD COLUMN result_document VARCHAR(255) DEFAULT NULL");
             echo "Column added.\n";
        } else {
             echo "Column 'result_document' already exists.\n";
        }
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
