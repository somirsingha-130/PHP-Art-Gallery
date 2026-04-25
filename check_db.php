<?php
require_once 'includes/db_connect.php';

echo "<div style='font-family: sans-serif; padding: 20px; border: 1px solid #ccc; border-radius: 10px; max-width: 600px; margin: 50px auto;'>";

try {
    // 1. Check Connection
    if ($pdo) {
        echo "<h2 style='color: green;'>✅ Database Connected Successfully!</h2>";
        echo "<p>Host: <b>localhost</b></p>";
        echo "<p>Database: <b>art_gallery</b></p>";
    }

    // 2. Check Admin Table
    $stmt = $pdo->query("SELECT COUNT(*) FROM Admin");
    $count = $stmt->fetchColumn();
    
    echo "<hr>";
    echo "<h3>Table Status:</h3>";
    echo "<p>Admin Users Found: <b>$count</b></p>";

    if ($count > 0) {
        $stmt = $pdo->query("SELECT username FROM Admin");
        $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "<p>Available Usernames: <b>" . implode(", ", $users) . "</b></p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Warning: No admin users found. Run reset.php to create one.</p>";
    }

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ Connection Failed!</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your <b>includes/db_connect.php</b> file.</p>";
}

echo "<br><a href='index.php'>Go to Dashboard</a> | <a href='reset.php'>Run Reset Script</a>";
echo "</div>";
?>
