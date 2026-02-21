<?php
/**
 * Clayora – One-time admin account creator.
 * Visit: http://localhost/Clayora/create-admin.php
 * DELETE this file after use!
 */
require_once 'config/db.php';

$name     = 'Taniya Borkar';
$email    = 'taniyaborkar234@gmail.com';
$password = 'Taniya@123';        // ← change this before visiting
$role     = 'super_admin';

$hashed = password_hash($password, PASSWORD_DEFAULT);
$exists = db_fetch_one("SELECT id FROM users WHERE email=?", [$email]);

if ($exists) {
    // Update existing account to admin role
    db_query("UPDATE users SET role='super_admin', password=?, is_blocked=0 WHERE email=?", [$hashed, $email]);
    echo "✅ Admin role applied to existing account: <strong>$email</strong>";
} else {
    db_query(
        "INSERT INTO users (name, email, password, role, is_blocked) VALUES (?,?,?,?,0)",
        [$name, $email, $hashed, $role]
    );
    echo "✅ Admin account created!";
}

echo "<br><br><strong>Email:</strong> $email<br><strong>Password:</strong> $password";
echo "<br><br><span style='color:red;font-weight:bold;'>⚠️ DELETE this file (create-admin.php) immediately after use!</span>";
?>
