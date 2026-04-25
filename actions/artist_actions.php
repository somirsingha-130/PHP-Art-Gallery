<?php
require_once '../includes/db_connect.php';
require_once '../includes/auth_check.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = $_POST['name'];
        $birthplace = $_POST['birthplace'];
        $age = $_POST['age'];
        $style_of_art = $_POST['style_of_art'];
        $biography = $_POST['biography'] ?? '';
        $image_path = $_POST['image_path'] ?? 'assets/img/default-artist.jpg';

        $stmt = $pdo->prepare('INSERT INTO Artist (name, birthplace, age, style_of_art, biography, image_path) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $birthplace, $age, $style_of_art, $biography, $image_path]);
    } 
    elseif ($action === 'edit') {
        $id = $_POST['artist_id'];
        $name = $_POST['name'];
        $birthplace = $_POST['birthplace'];
        $age = $_POST['age'];
        $style_of_art = $_POST['style_of_art'];
        $biography = $_POST['biography'] ?? '';
        $image_path = $_POST['image_path'] ?? 'assets/img/default-artist.jpg';

        $stmt = $pdo->prepare('UPDATE Artist SET name = ?, birthplace = ?, age = ?, style_of_art = ?, biography = ?, image_path = ? WHERE artist_id = ?');
        $stmt->execute([$name, $birthplace, $age, $style_of_art, $biography, $image_path, $id]);
    } 
    elseif ($action === 'delete') {
        $id = $_POST['artist_id'];
        $stmt = $pdo->prepare('DELETE FROM Artist WHERE artist_id = ?');
        $stmt->execute([$id]);
    }

    header('Location: ../artists.php');
    exit();
}
?>
