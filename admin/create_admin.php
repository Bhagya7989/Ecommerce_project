<?php
// Include your database connection
include '../includes/db.php';

// -------- CONFIGURE ADMIN DETAILS HERE --------
$adminUsername = 'Super Admin';
$adminEmail = 'adminproject@gmail.com';
$plainPassword = 'admin@123'; // Change this to your desired password

// Hash the password for security
$hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);

try {
    // Prepare the SQL insert statement
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, created_at) 
                            VALUES (:username, :email, :password, 'admin', NOW())");
    $stmt->execute([
        ':username' => $adminUsername,
        ':email'    => $adminEmail,
        ':password' => $hashedPassword
    ]);

    echo "<p style='color:green; font-family:Arial;'>✅ Admin user created successfully!</p>";
    echo "<p>Email: <b>$adminEmail</b></p>";
    echo "<p>Password: <b>$plainPassword</b> (hashed before saving)</p>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
