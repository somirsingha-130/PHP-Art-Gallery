<?php
require_once '../includes/db_connect.php';
require_once 'includes/auth.php';
check_auth();

$user_id = $_SESSION['user_id'];
$page_title = 'My Wishlist';

// Handle removal
if (isset($_POST['remove_id'])) {
    $stmt = $pdo->prepare("DELETE FROM Wishlist WHERE user_id = ? AND artwork_id = ?");
    $stmt->execute([$user_id, $_POST['remove_id']]);
    header("Location: wishlist.php");
    exit();
}

// Get wishlist items
$stmt = $pdo->prepare("SELECT a.*, ar.name as artist_name, w.wishlist_id 
                      FROM Wishlist w 
                      JOIN Artwork a ON w.artwork_id = a.artwork_id 
                      JOIN Artist ar ON a.artist_id = ar.artist_id 
                      WHERE w.user_id = ? 
                      ORDER BY w.created_at DESC");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">My Wishlist</h2>
    </div>
</div>

<div class="row g-4">
    <?php if (empty($items)): ?>
    <div class="col-12 text-center py-5">
        <div class="mb-3"><i class="bi bi-heart text-muted display-1"></i></div>
        <p class="text-muted fs-5">Your wishlist is empty.</p>
        <a href="artworks.php" class="btn btn-primary mt-3">Explore Artworks</a>
    </div>
    <?php else: ?>
        <?php foreach ($items as $art): ?>
        <div class="col-md-3">
            <div class="card h-100">
                <img src="../<?php echo $art['image_path']; ?>" class="card-img-top artwork-img" alt="...">
                <div class="card-body">
                    <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($art['title']); ?></h6>
                    <p class="text-muted small mb-3">By <?php echo htmlspecialchars($art['artist_name']); ?></p>
                    <div class="d-grid gap-2">
                        <a href="details.php?id=<?php echo $art['artwork_id']; ?>" class="btn btn-sm btn-dark">View Details</a>
                        <form method="POST" action="">
                            <input type="hidden" name="remove_id" value="<?php echo $art['artwork_id']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
