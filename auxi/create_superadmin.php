<?php
require_once 'app/Config/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    $email = 'superadmin@secon.com';
    $password = 'super123';
    $role = 'admin'; // Using 'admin' role as per schema enum. Logic probably handles 'admin' as superadmin or normal admin.

    // Check if user exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        echo "Superadmin user already exists.\n";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $db->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
        if ($stmt->execute([$email, $hashedPassword, $role])) {
            echo "Superadmin user created successfully.\n";
            echo "Email: $email\n";
            echo "Password: $password\n";
        } else {
            echo "Failed to create superadmin user.\n";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
