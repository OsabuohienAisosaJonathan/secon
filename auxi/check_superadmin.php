<?php
require_once 'app/Config/Database.php';

$outputFile = 'superadmin_status.txt';
$status = "Starting check...\n";

try {
    $db = Database::getInstance()->getConnection();

    $email = 'superadmin@secon.com';
    $password = 'super123'; 
    $role = 'admin';

    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        $status .= "Superadmin user ALREADY EXISTS.\n";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $db->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
        if ($stmt->execute([$email, $hashedPassword, $role])) {
            $status .= "Superadmin user CREATED successfully.\n";
        } else {
            $status .= "FAILED to create superadmin user.\n";
        }
    }
} catch (Exception $e) {
    $status .= "Error: " . $e->getMessage() . "\n";
}

file_put_contents($outputFile, $status);
echo nl2br($status);
