<?php
require_once '../includes/db_connect.php';
require_once '../includes/auth_check.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = $_POST['category_name'];
        $stmt = $pdo->prepare('INSERT INTO Classification (category_name) VALUES (?)');
        $stmt->execute([$name]);
    } 
    elseif ($action === 'edit') {
        $id = $_POST['classification_id'];
        $name = $_POST['category_name'];
        $stmt = $pdo->prepare('UPDATE Classification SET category_name = ? WHERE classification_id = ?');
        $stmt->execute([$name, $id]);
    } 
    elseif ($action === 'delete') {
        $id = $_POST['classification_id'];
        $stmt = $pdo->prepare('DELETE FROM Classification WHERE classification_id = ?');
        $stmt->execute([$id]);
    }

    header('Location: ../classifications.php');
    exit();
}
?>
