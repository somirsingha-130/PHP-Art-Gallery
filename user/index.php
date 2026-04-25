<?php
require_once '../includes/db_connect.php';
require_once 'includes/auth.php';
check_auth();

$user_id = $_SESSION['user_id'];
$page_title = 'Dashboard';
$auto_refresh = true;

// Get counts
$stmt = $pdo->prepare("SELECT COUNT(*) FROM Artwork_Views WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_viewed = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM Wishlist WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_wishlist = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM Purchase WHERE user_id = ? AND status = 'Completed'");
$stmt->execute([$user_id]);
$total_purchased = $stmt->fetchColumn();

// Latest Artworks
$stmt = $pdo->query("SELECT a.*, ar.name as artist_name FROM Artwork a JOIN Artist ar ON a.artist_id = ar.artist_id ORDER BY a.artwork_id DESC LIMIT 4");
$latest_artworks = $stmt->fetchAll();

// Recently Updated Artworks
$stmt = $pdo->query("SELECT a.*, ar.name as artist_name FROM Artwork a JOIN Artist ar ON a.artist_id = ar.artist_id ORDER BY a.updated_at DESC LIMIT 4");
$updated_artworks = $stmt->fetchAll();

// Notifications logic (Mocking data change check)
$notifications = [];
if (isset($_SESSION['last_check_time'])) {
    // Check for both new and updated artworks
    $stmt = $pdo->prepare("SELECT title, availability, price FROM Artwork WHERE created_at > ? OR updated_at > ?");
    $stmt->execute([$_SESSION['last_check_time'], $_SESSION['last_check_time']]);
    $changes = $stmt->fetchAll();
    foreach ($changes as $change) {
        $notifications[] = "Update: " . $change['title'] . " is now " . $change['availability'] . " at $" . number_format($change['price'], 2);
    }
}
$_SESSION['last_check_time'] = date('Y-m-d H:i:s');

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary text-white p-4">
            <h2 class="fw-bold mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p class="mb-0 opacity-75">Here's what's happening in the gallery today.</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card stat-card text-center">
            <div class="text-primary mb-2"><i class="bi bi-eye"></i></div>
            <h3 class="fw-bold mb-0"><?php echo $total_viewed; ?></h3>
            <p class="text-muted mb-0">Artworks Viewed</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card text-center">
            <div class="text-danger mb-2"><i class="bi bi-heart"></i></div>
            <h3 class="fw-bold mb-0"><?php echo $total_wishlist; ?></h3>
            <p class="text-muted mb-0">In Wishlist</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card text-center">
            <div class="text-success mb-2"><i class="bi bi-bag-check"></i></div>
            <h3 class="fw-bold mb-0"><?php echo $total_purchased; ?></h3>
            <p class="text-muted mb-0">Artworks Purchased</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Latest Artworks</h4>
            <a href="artworks.php" class="text-decoration-none small">View All</a>
        </div>
        <div class="row g-3">
            <?php foreach ($latest_artworks as $art): ?>
            <div class="col-6">
                <div class="card h-100">
                    <img src="../<?php echo $art['image_path']; ?>" class="card-img-top artwork-img" alt="...">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($art['title']); ?></h6>
                        <p class="text-muted small mb-0"><?php echo htmlspecialchars($art['artist_name']); ?></p>
                        <div class="mt-2 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">$<?php echo number_format($art['price'], 2); ?></span>
                            <a href="details.php?id=<?php echo $art['artwork_id']; ?>" class="btn btn-sm btn-outline-primary py-0">Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Recently Updated</h4>
        </div>
        <div class="list-group shadow-sm">
            <?php foreach ($updated_artworks as $art): ?>
            <a href="details.php?id=<?php echo $art['artwork_id']; ?>" class="list-group-item list-group-item-action border-0 p-3 mb-2 rounded shadow-sm">
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($art['title']); ?></h6>
                    <small class="text-muted"><?php echo $art['availability']; ?></small>
                </div>
                <p class="mb-1 small text-muted">By <?php echo htmlspecialchars($art['artist_name']); ?></p>
                <small class="text-primary fw-bold">$<?php echo number_format($art['price'], 2); ?></small>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if (!empty($notifications)): ?>
<div class="notification-bar">
    <?php foreach ($notifications as $note): ?>
    <div class="alert alert-info alert-dismissible fade show shadow" role="alert">
        <strong>Notice:</strong> <?php echo $note; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
