<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    // Reset schools table for this update (Optional, but ensures clean list)
    // $db->exec("TRUNCATE TABLE schools"); // Keeping existing ones for now to avoid FK issues if testing

    $schools = [
         // Lagos
        ['King\'s College', 'Lagos Island, Lagos', 'Lagos Island'],
        ['Queen\'s College', 'Yaba, Lagos', 'Mainland'],
        ['Federal Government College', 'Ijanikin, Lagos', 'Ojo'],
        ['CMS Grammar School', 'Bariga, Lagos', 'Shomolu'],
        ['Methodist Boys\' High School', 'VI, Lagos', 'Eti-Osa'],
        ['Holy Child College', 'Ikoyi, Lagos', 'Eti-Osa'],
        ['St. Gregory\'s College', 'Obalende, Lagos', 'Ikoyi'],
        ['Igbobi College', 'Yaba, Lagos', 'Shomolu'],
        
        // Abuja
        ['Federal Government Boys\' College', 'Apo, Abuja', 'Abuja Municipal'],
        ['Loyola Jesuit College', 'Gidan Mangoro, Abuja', 'Abuja Municipal'],
        ['Garki Secondary School', 'Garki, Abuja', 'Abuja Municipal'],

        // Others
        ['Christ the King College', 'Onitsha, Anambra', 'Onitsha North'],
        ['Dennis Memorial Grammar School', 'Onitsha, Anambra', 'Onitsha North'],
        ['Government College', 'Umuahia, Abia', 'Umuahia North'],
        ['Barewa College', 'Zaria, Kaduna', 'Zaria'],
        ['Sultana Bhatt Secondary School', 'Sokoto', 'Sokoto North'],
        ['Mayflower School', 'Ikenne, Ogun', 'Ikenne'],
        ['Abeokuta Grammar School', 'Abeokuta, Ogun', 'Abeokuta South'],
        ['Hope Waddell Training Institution', 'Calabar, Cross River', 'Calabar Municipal'],
    ];

    $sql = "INSERT INTO schools (name, address, catchment_lga, capacity) VALUES (?, ?, ?, 50)"; // Default capacity 50
    $stmt = $db->prepare($sql);
    
    // Check duplication to prevent errors on repeated runs
    $checkStmt = $db->prepare("SELECT COUNT(*) FROM schools WHERE name = ?");

    foreach ($schools as $school) {
        $checkStmt->execute([$school[0]]);
        if ($checkStmt->fetchColumn() == 0) {
            $stmt->execute($school);
            echo "Added: " . $school[0] . "\n";
        }
    }

    echo "School list updated successfully.\n";

} catch (Exception $e) {
    echo "Seeding Failed: " . $e->getMessage() . "\n";
}
