<?php
require_once 'includes/db.php';

$schema = file_get_contents('schema.sql');

try {
    $conn->exec($schema);
    echo "Database initialized successfully! <br>";
    
    // Create an admin user if none exists
    $admin_exists = fetchOne("SELECT id FROM users WHERE role = 'admin'");
    if (!$admin_exists) {
        $name = "Admin User";
        $email = "admin@lms.com";
        $pass = password_hash("admin123", PASSWORD_BCRYPT);
        executeQuery("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')", [$name, $email, $pass]);
        echo "Default Admin created: admin@lms.com / admin123";
    }
} catch (PDOException $e) {
    echo "Initialization failed: " . $e->getMessage();
}
?>
