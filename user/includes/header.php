<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'User Dashboard'; ?> - Art Gallery</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/user-style.css">
    <?php if (isset($auto_refresh) && $auto_refresh): ?>
    <meta http-equiv="refresh" content="10">
    <?php endif; ?>
</head>
<body class="bg-light">
<?php include 'navbar.php'; ?>
<div class="container py-4">
