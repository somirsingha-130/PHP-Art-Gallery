<?php
require_once '../includes/db_connect.php';
require_once 'includes/auth.php';
check_auth();

$user_id = $_SESSION['user_id'];
$artwork_id = $_GET['id'] ?? 0;

if (!$artwork_id) {
    header("Location: artworks.php");
    exit();
}

// Track view
$stmt = $pdo->prepare("INSERT INTO Artwork_Views (user_id, artwork_id) VALUES (?, ?)");
$stmt->execute([$user_id, $artwork_id]);

// Get artwork details
$stmt = $pdo->prepare("SELECT a.*, ar.name as artist_name, c.category_name 
                      FROM Artwork a 
                      JOIN Artist ar ON a.artist_id = ar.artist_id 
                      JOIN Classification c ON a.classification_id = c.classification_id 
                      WHERE a.artwork_id = ?");
$stmt->execute([$artwork_id]);
$art = $stmt->fetch();

if (!$art) {
    die("Artwork not found.");
}

$page_title = $art['title'];

// Check if in wishlist
$stmt = $pdo->prepare("SELECT wishlist_id FROM Wishlist WHERE user_id = ? AND artwork_id = ?");
$stmt->execute([$user_id, $artwork_id]);
$is_in_wishlist = $stmt->fetch();

// Related Artworks (same category)
$stmt = $pdo->prepare("SELECT a.*, ar.name as artist_name FROM Artwork a 
                      JOIN Artist ar ON a.artist_id = ar.artist_id 
                      WHERE a.classification_id = ? AND a.artwork_id != ? LIMIT 3");
$stmt->execute([$art['classification_id'], $artwork_id]);
$related = $stmt->fetchAll();

// Handle Wishlist Action
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'add_wishlist') {
        $stmt = $pdo->prepare("INSERT INTO Wishlist (user_id, artwork_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $artwork_id]);
    } elseif ($_POST['action'] == 'remove_wishlist') {
        $stmt = $pdo->prepare("DELETE FROM Wishlist WHERE user_id = ? AND artwork_id = ?");
        $stmt->execute([$user_id, $artwork_id]);
    }
    header("Location: details.php?id=$artwork_id");
    exit();
}

include 'includes/header.php';
?>

<div class="row g-5">
    <!-- Image -->
    <div class="col-md-7">
        <div class="card overflow-hidden shadow">
            <img src="../<?php echo $art['image_path']; ?>" class="img-fluid" alt="...">
        </div>
    </div>
    
    <!-- Info -->
    <div class="col-md-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="artworks.php">Gallery</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($art['category_name']); ?></li>
            </ol>
        </nav>
        
        <h1 class="fw-bold mb-1"><?php echo htmlspecialchars($art['title']); ?></h1>
        <p class="fs-5 text-muted mb-4">By <span class="text-dark fw-semibold"><?php echo htmlspecialchars($art['artist_name']); ?></span></p>
        
        <div class="card p-4 mb-4 bg-white border">
            <h3 class="fw-bold text-primary mb-3">$<?php echo number_format($art['price'], 2); ?></h3>
            
            <div class="d-grid gap-2">
                <?php if ($art['availability'] == 'Available'): ?>
                <form action="purchases.php" method="POST">
                    <input type="hidden" name="artwork_id" value="<?php echo $art['artwork_id']; ?>">
                    <button type="submit" name="buy_now" class="btn btn-primary btn-lg w-100 py-3 fw-bold">Purchase Now</button>
                </form>
                <?php else: ?>
                <button class="btn btn-secondary btn-lg w-100 py-3 fw-bold" disabled><?php echo $art['availability']; ?></button>
                <?php endif; ?>

                <form method="POST" action="">
                    <?php if ($is_in_wishlist): ?>
                        <input type="hidden" name="action" value="remove_wishlist">
                        <button type="submit" class="btn btn-outline-danger w-100 py-2">
                            <i class="bi bi-heart-fill"></i> Remove from Wishlist
                        </button>
                    <?php else: ?>
                        <input type="hidden" name="action" value="add_wishlist">
                        <button type="submit" class="btn btn-outline-dark w-100 py-2">
                            <i class="bi bi-heart"></i> Add to Wishlist
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-6">
                <p class="text-muted small mb-1">Year Created</p>
                <p class="fw-bold"><?php echo $art['year_created']; ?></p>
            </div>
            <div class="col-6">
                <p class="text-muted small mb-1">Type of Art</p>
                <p class="fw-bold"><?php echo htmlspecialchars($art['type_of_art']); ?></p>
            </div>
            <div class="col-6">
                <p class="text-muted small mb-1">Status</p>
                <p class="fw-bold"><?php echo $art['availability']; ?></p>
            </div>
        </div>
        
        <h5 class="fw-bold">Description</h5>
        <p class="text-muted"><?php echo nl2br(htmlspecialchars($art['description'])); ?></p>
    </div>
</div>

<!-- Related Artworks -->
<?php if (!empty($related)): ?>
<div class="row mt-5 pt-5">
    <div class="col-12">
        <h4 class="fw-bold mb-4">Related Artworks</h4>
    </div>
    <?php foreach ($related as $rel): ?>
    <div class="col-md-4">
        <div class="card h-100">
            <img src="../<?php echo $rel['image_path']; ?>" class="card-img-top artwork-img" alt="...">
            <div class="card-body">
                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($rel['title']); ?></h6>
                <p class="text-muted small mb-2"><?php echo htmlspecialchars($rel['artist_name']); ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-primary fw-bold">$<?php echo number_format($rel['price'], 2); ?></span>
                    <a href="details.php?id=<?php echo $rel['artwork_id']; ?>" class="btn btn-sm btn-outline-dark">View</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
