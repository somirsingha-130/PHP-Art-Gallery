<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth_check.php';
require_login();

// Fetch statistics
$artist_count = $pdo->query('SELECT COUNT(*) FROM Artist')->fetchColumn();
$artwork_count = $pdo->query('SELECT COUNT(*) FROM Artwork')->fetchColumn();
$customer_count = $pdo->query('SELECT COUNT(*) FROM Users')->fetchColumn();
$purchase_count = $pdo->query('SELECT COUNT(*) FROM Purchase')->fetchColumn();
$total_revenue = $pdo->query('SELECT SUM(amount) FROM Purchase')->fetchColumn() ?: 0;

// Fetch recent purchases
$stmt = $pdo->query('
    SELECT p.*, u.name as customer_name, a.title as artwork_title 
    FROM Purchase p
    JOIN Users u ON p.user_id = u.user_id
    JOIN Artwork a ON p.artwork_id = a.artwork_id
    ORDER BY p.purchase_date DESC
    LIMIT 5
');
$recent_purchases = $stmt->fetchAll();

// Fetch category summary
$category_summary = $pdo->query('
    SELECT c.category_name, COUNT(a.artwork_id) as count
    FROM Classification c
    LEFT JOIN Artwork a ON c.classification_id = a.classification_id
    GROUP BY c.classification_id
')->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <a href="artists.php" class="text-decoration-none">
            <div class="card border-0 shadow-sm stat-card h-100 text-black">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 small opacity-75">Total Artists</h6>
                            <h2 class="mb-0 fw-bold"><?php echo $artist_count; ?></h2>
                        </div>
                        <div class="icon-shape bg-white bg-opacity-25 rounded-3 p-3">
                            <i class="bi bi-person-badge fs-3 text-black"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="artworks.php" class="text-decoration-none">
            <div class="card border-0 shadow-sm stat-card h-100 text-black">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 small opacity-75">Total Artworks</h6>
                            <h2 class="mb-0 fw-bold"><?php echo $artwork_count; ?></h2>
                        </div>
                        <div class="icon-shape bg-white bg-opacity-25 rounded-3 p-3">
                            <i class="bi bi-image fs-3 text-black"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="customers.php" class="text-decoration-none">
            <div class="card border-0 shadow-sm stat-card h-100 text-black">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 small opacity-75">Total Customers</h6>
                            <h2 class="mb-0 fw-bold"><?php echo $customer_count; ?></h2>
                        </div>
                        <div class="icon-shape bg-white bg-opacity-25 rounded-3 p-3">
                            <i class="bi bi-people fs-3 text-black"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="purchases.php" class="text-decoration-none">
            <div class="card border-0 shadow-sm stat-card h-100 text-black">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1 small opacity-75">Total Revenue</h6>
                            <h2 class="mb-0 fw-bold">$<?php echo number_format($total_revenue, 2); ?></h2>
                        </div>
                        <div class="icon-shape bg-white bg-opacity-25 rounded-3 p-3">
                            <i class="bi bi-cash-stack fs-3 text-black"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-bold">Recent Purchases</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Customer</th>
                                <th>Artwork</th>
                                <th class="text-end pe-4">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($recent_purchases) > 0): ?>
                                <?php foreach ($recent_purchases as $purchase): ?>
                                    <tr>
                                        <td class="ps-4"><?php echo date('M d, Y', strtotime($purchase['purchase_date'])); ?></td>
                                        <td><span class="fw-medium"><?php echo $purchase['customer_name']; ?></span></td>
                                        <td><?php echo $purchase['artwork_title']; ?></td>
                                        <td class="text-end pe-4 text-success fw-bold">$<?php echo number_format($purchase['amount'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No recent purchases found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-top-0 py-3 text-center">
                <a href="purchases.php" class="btn btn-sm btn-link text-decoration-none">View All Purchases <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-bold">Artworks by Category</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php foreach ($category_summary as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle p-2 me-3">
                                    <i class="bi bi-tag text-primary"></i>
                                </div>
                                <span class="fw-medium"><?php echo $item['category_name']; ?></span>
                            </div>
                            <span class="badge bg-primary rounded-pill"><?php echo $item['count']; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
