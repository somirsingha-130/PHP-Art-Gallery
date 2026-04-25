<?php
require_once 'includes/db_connect.php';

// Generate a fresh hash for 'admin123'
$new_password = password_hash('admin123', PASSWORD_DEFAULT);

try {
    // Check if admin exists first
    $check = $pdo->prepare("SELECT * FROM Admin WHERE username = 'admin'");
    $check->execute();
    
    if ($check->rowCount() == 0) {
        // If admin doesn't exist, create it
        $stmt = $pdo->prepare("INSERT INTO Admin (username, password) VALUES ('admin', ?)");
        $stmt->execute([$new_password]);
    } else {
        // If admin exists, update password
        $stmt = $pdo->prepare("UPDATE Admin SET password = ? WHERE username = 'admin'");
        $stmt->execute([$new_password]);
    }
    
    echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
    echo "<h2 style='color: #28a745;'>✅ Admin Password Reset Successful!</h2>";
    echo "<p>Username: <b>admin</b></p>";
    echo "<p>Password: <b>admin123</b></p>";
    echo "<br><a href='login.php' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
    echo "</div>";
} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ Error:</h2>" . $e->getMessage();
}
?>
