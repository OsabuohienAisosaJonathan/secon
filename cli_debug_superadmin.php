<?php
require_once 'app/Config/Database.php';

echo "Script Started...\n";

try {
    $db = Database::getInstance()->getConnection();
    echo "DB Connected.\n";

    $email = 'superadmin@secon.com';
    $password = 'super123'; 
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $role = 'admin';

    // Update if exists, Insert if not
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        echo "User $email exists. Updating password...\n";
        $update = $db->prepare("UPDATE users SET password = ?, role = ? WHERE email = ?");
        $update->execute([$hashedPassword, $role, $email]);
        echo "Password updated.\n";
    } else {
        echo "User $email does not exist. Creating...\n";
        $insert = $db->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
        $insert->execute([$email, $hashedPassword, $role]);
        echo "User created.\n";
    }

    // Also fix admin@secon.com just in case
    $adminEmail = 'admin@secon.com';
    $adminPass = 'password';
    $adminHash = password_hash($adminPass, PASSWORD_BCRYPT);
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);
    if ($stmt->fetch()) {
         $db->prepare("UPDATE users SET password = ? WHERE email = ?")->execute([$adminHash, $adminEmail]);
         echo "Admin user password reset.\n";
    }

    echo "DONE.\n";

} catch (Exception $e) {
    echo "FATAL ERROR: " . $e->getMessage() . "\n";
}
