<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    // Check if schools exist
    $stmt = $db->query("SELECT COUNT(*) FROM schools");
    if ($stmt->fetchColumn() > 0) {
        echo "Schools already seeded.\n";
        exit;
    }

    $schools = [
        ['King\'s College', 'Lagos Island', 'Lagos Island', 50],
        ['Queen\'s College', 'Yaba', 'Mainland', 50],
        ['Federal Government College', 'Ijanikin', 'Ojo', 50],
        ['Command Day Secondary School', 'Oshodi', 'Oshodi-Isolo', 50],
        ['CMS Grammar School', 'Bariga', 'Shomolu', 50]
    ];

    $sql = "INSERT INTO schools (name, address, catchment_lga, capacity) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);

    foreach ($schools as $school) {
        $stmt->execute($school);
    }

    echo "Schools seeded successfully.\n";

} catch (Exception $e) {
    echo "Seeding Failed: " . $e->getMessage() . "\n";
}
