<?php
require_once '../includes/db_connect.php';
require_once '../includes/auth_check.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $user_id = $_POST['user_id'];
        $artwork_id = $_POST['artwork_id'];
        $amount = $_POST['amount'];

        $stmt = $pdo->prepare('INSERT INTO Purchase (user_id, artwork_id, amount) VALUES (?, ?, ?)');
        $stmt->execute([$user_id, $artwork_id, $amount]);

        // Update user total_amount_spent
        $stmt = $pdo->prepare('UPDATE Users SET total_amount_spent = total_amount_spent + ? WHERE user_id = ?');
        $stmt->execute([$amount, $user_id]);
    } 
    elseif ($action === 'delete') {
        $id = $_POST['purchase_id'];

        // Get purchase details to update user
        $stmt = $pdo->prepare('SELECT user_id, amount FROM Purchase WHERE purchase_id = ?');
        $stmt->execute([$id]);
        $purchase = $stmt->fetch();

        if ($purchase) {
            $stmt = $pdo->prepare('DELETE FROM Purchase WHERE purchase_id = ?');
            $stmt->execute([$id]);

            // Update user total_amount_spent
            $stmt = $pdo->prepare('UPDATE Users SET total_amount_spent = total_amount_spent - ? WHERE user_id = ?');
            $stmt->execute([$purchase['amount'], $purchase['user_id']]);
        }
    }

    header('Location: ../purchases.php');
    exit();
}
?>
