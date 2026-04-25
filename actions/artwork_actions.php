<?php
require_once '../includes/db_connect.php';
require_once '../includes/auth_check.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title = $_POST['title'];
        $year = $_POST['year_created'];
        $type = $_POST['type_of_art'];
        $price = $_POST['price'];
        $artist_id = $_POST['artist_id'];
        $class_id = $_POST['classification_id'];
        $image_path = $_POST['image_path'] ?? 'assets/img/default-art.jpg';
        $description = $_POST['description'] ?? '';
        $extra_info = $_POST['extra_info'] ?? '';

        $stmt = $pdo->prepare('INSERT INTO Artwork (title, year_created, type_of_art, price, artist_id, classification_id, image_path, description, extra_info) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$title, $year, $type, $price, $artist_id, $class_id, $image_path, $description, $extra_info]);
    } 
    elseif ($action === 'edit') {
        $id = $_POST['artwork_id'];
        $title = $_POST['title'];
        $year = $_POST['year_created'];
        $type = $_POST['type_of_art'];
        $price = $_POST['price'];
        $artist_id = $_POST['artist_id'];
        $class_id = $_POST['classification_id'];
        $image_path = $_POST['image_path'] ?? 'assets/img/default-art.jpg';
        $description = $_POST['description'] ?? '';
        $extra_info = $_POST['extra_info'] ?? '';

        $stmt = $pdo->prepare('UPDATE Artwork SET title = ?, year_created = ?, type_of_art = ?, price = ?, artist_id = ?, classification_id = ?, image_path = ?, description = ?, extra_info = ? WHERE artwork_id = ?');
        $stmt->execute([$title, $year, $type, $price, $artist_id, $class_id, $image_path, $description, $extra_info, $id]);
    } 
    elseif ($action === 'delete') {
        $id = $_POST['artwork_id'];
        $stmt = $pdo->prepare('DELETE FROM Artwork WHERE artwork_id = ?');
        $stmt->execute([$id]);
    }

    header('Location: ../artworks.php');
    exit();
}
?>
