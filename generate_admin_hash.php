<?php
// Utility script to generate password hash for admin user
// Run this once: php generate_admin_hash.php

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n";
echo "\n";
echo "Use this hash in your SQL file or update the users table:\n";
echo "UPDATE users SET password = '" . $hash . "' WHERE username = 'admin';\n";
?>

