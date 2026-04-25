<?php
require_once '../includes/db_connect.php';
require_once 'includes/auth.php';
check_auth();

$page_title = 'Browse Artworks';
$auto_refresh = true;

// Filters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$artist = $_GET['artist'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$availability = $_GET['availability'] ?? '';

$query = "SELECT a.*, ar.name as artist_name, c.category_name 
          FROM Artwork a 
          JOIN Artist ar ON a.artist_id = ar.artist_id 
          JOIN Classification c ON a.classification_id = c.classification_id 
          WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND a.title LIKE ?";
    $params[] = "%$search%";
}
if ($category) {
    $query .= " AND a.classification_id = ?";
    $params[] = $category;
}
if ($artist) {
    $query .= " AND a.artist_id = ?";
    $params[] = $artist;
}
if ($min_price) {
    $query .= " AND a.price >= ?";
    $params[] = $min_price;
}
if ($max_price) {
    $query .= " AND a.price <= ?";
    $params[] = $max_price;
}
if ($availability) {
    $query .= " AND a.availability = ?";
    $params[] = $availability;
}

$query .= " ORDER BY a.artwork_id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$artworks = $stmt->fetchAll();

// Get filter options
$categories = $pdo->query("SELECT * FROM Classification")->fetchAll();
$artists = $pdo->query("SELECT * FROM Artist")->fetchAll();

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Browse Gallery</h2>
    </div>
</div>

<div class="row">
    <!-- Filters Sidebar -->
    <div class="col-md-3 mb-4">
        <div class="card p-3 shadow-sm border-0">
            <h5 class="fw-bold mb-3">Filters</h5>
            <form method="GET" action="">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Search Title</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search...">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Category</label>
                    <select name="category" class="form-select form-select-sm">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['classification_id']; ?>" <?php echo $category == $cat['classification_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Artist</label>
                    <select name="artist" class="form-select form-select-sm">
                        <option value="">All Artists</option>
                        <?php foreach ($artists as $art): ?>
                        <option value="<?php echo $art['artist_id']; ?>" <?php echo $artist == $art['artist_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($art['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Price Range</label>
                    <div class="input-group input-group-sm">
                        <input type="number" name="min_price" class="form-control" placeholder="Min" value="<?php echo htmlspecialchars($min_price); ?>">
                        <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?php echo htmlspecialchars($max_price); ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Availability</label>
                    <select name="availability" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="Available" <?php echo $availability == 'Available' ? 'selected' : ''; ?>>Available</option>
                        <option value="Sold" <?php echo $availability == 'Sold' ? 'selected' : ''; ?>>Sold</option>
                        <option value="Reserved" <?php echo $availability == 'Reserved' ? 'selected' : ''; ?>>Reserved</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">Apply Filters</button>
                <a href="artworks.php" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </form>
        </div>
    </div>

    <!-- Artworks Grid -->
    <div class="col-md-9">
        <div class="row g-4">
            <?php if (empty($artworks)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No artworks found matching your criteria.</p>
            </div>
            <?php else: ?>
                <?php foreach ($artworks as $art): ?>
                <div class="col-md-4">
                    <div class="card h-100 position-relative">
                        <span class="availability-badge badge-<?php echo strtolower($art['availability']); ?>">
                            <?php echo $art['availability']; ?>
                        </span>
                        <img src="../<?php echo $art['image_path']; ?>" class="card-img-top artwork-img" alt="...">
                        <div class="card-body">
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($art['title']); ?></h5>
                            <p class="text-muted small mb-2">By <?php echo htmlspecialchars($art['artist_name']); ?></p>
                            <div class="mb-3">
                                <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($art['category_name']); ?></span>
                                <span class="badge bg-light text-dark border"><?php echo $art['year_created']; ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="text-primary fw-bold mb-0">$<?php echo number_format($art['price'], 2); ?></h5>
                                <a href="details.php?id=<?php echo $art['artwork_id']; ?>" class="btn btn-sm btn-dark">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
