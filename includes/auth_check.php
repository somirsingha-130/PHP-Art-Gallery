<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to check if user is logged in
function require_login() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit();
    }
}

// Function to redirect if already logged in
function redirect_if_logged_in() {
    if (isset($_SESSION['admin_id'])) {
        header('Location: index.php');
        exit();
    }
}
?>
