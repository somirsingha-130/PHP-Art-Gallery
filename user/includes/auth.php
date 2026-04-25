<?php
// user/includes/auth.php
session_start();

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function check_auth() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}
?>
