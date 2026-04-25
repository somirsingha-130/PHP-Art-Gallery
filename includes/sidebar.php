<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav id="sidebar" class="bg-dark text-white">
    <div class="sidebar-header p-4">
        <h4 class="mb-0 fw-bold"><span class="text-rainbow"><i class="bi bi-palette-fill me-2"></i>ArtGallery</span></h4>
        <small class="text-white opacity-75">Management System</small>
    </div>
    <ul class="list-unstyled components px-3">
        <li class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
            <a href="index.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        </li>
        <li class="<?php echo $current_page == 'artists.php' ? 'active' : ''; ?>">
            <a href="artists.php"><i class="bi bi-person-badge me-2"></i> Artists</a>
        </li>
        <li class="<?php echo $current_page == 'classifications.php' ? 'active' : ''; ?>">
            <a href="classifications.php"><i class="bi bi-tags me-2"></i> Classifications</a>
        </li>
        <li class="<?php echo $current_page == 'artworks.php' ? 'active' : ''; ?>">
            <a href="artworks.php"><i class="bi bi-image me-2"></i> Artworks</a>
        </li>
        <li class="<?php echo $current_page == 'customers.php' ? 'active' : ''; ?>">
            <a href="customers.php"><i class="bi bi-people me-2"></i> Customers</a>
        </li>
        <li class="<?php echo $current_page == 'purchases.php' ? 'active' : ''; ?>">
            <a href="purchases.php"><i class="bi bi-cart3 me-2"></i> Purchases</a>
        </li>
    </ul>
    <div class="sidebar-footer p-3 mt-auto">
        <a href="logout.php" class="btn btn-outline-danger w-100 btn-sm"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    </div>
</nav>

<div id="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container-fluid">
            <button type="button" id="sidebarCollapse" class="btn btn-light border">
                <i class="bi bi-list"></i>
            </button>
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 text-muted small">Welcome, <strong><?php echo $_SESSION['admin_username']; ?></strong></span>
                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?>
                </div>
            </div>
        </div>
    </nav>
    <div class="container-fluid p-4">
