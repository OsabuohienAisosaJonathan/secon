<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Database connected successfully.\n";

    $tables = ['schools', 'users', 'applicants', 'results', 'applications', 'admissions'];
    foreach ($tables as $table) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "Table '$table' exists.\n";
            $count = $db->query("SELECT count(*) FROM $table")->fetchColumn();
            echo " - Rows: $count\n";
            
            if ($table === 'schools') {
                $cols = $db->query("SHOW COLUMNS FROM schools")->fetchAll(PDO::FETCH_COLUMN);
                echo " - Columns: " . implode(', ', $cols) . "\n";
            }
        } else {
            echo "Table '$table' MISSING.\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
