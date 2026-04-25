<?php
require_once '../includes/db_connect.php';
require_once '../includes/auth_check.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = $_POST['name'];
        $address = $_POST['address'];
        $preferences = $_POST['preferences'];

        $stmt = $pdo->prepare('INSERT INTO Users (name, address, preferences) VALUES (?, ?, ?)');
        $stmt->execute([$name, $address, $preferences]);
    } 
    elseif ($action === 'edit') {
        $id = $_POST['user_id'];
        $name = $_POST['name'];
        $address = $_POST['address'];
        $preferences = $_POST['preferences'];

        $stmt = $pdo->prepare('UPDATE Users SET name = ?, address = ?, preferences = ? WHERE user_id = ?');
        $stmt->execute([$name, $address, $preferences, $id]);
    } 
    elseif ($action === 'delete') {
        $id = $_POST['user_id'];
        $stmt = $pdo->prepare('DELETE FROM Users WHERE user_id = ?');
        $stmt->execute([$id]);
    }

    header('Location: ../customers.php');
    exit();
}
?>
