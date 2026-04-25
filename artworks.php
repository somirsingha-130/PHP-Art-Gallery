<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth_check.php';
require_login();

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "
    SELECT a.*, ar.name as artist_name, c.category_name 
    FROM Artwork a
    LEFT JOIN Artist ar ON a.artist_id = ar.artist_id
    LEFT JOIN Classification c ON a.classification_id = c.classification_id
    WHERE 1=1
";
$params = [];

if ($search) {
    $sql .= ' AND (a.title LIKE ? OR a.type_of_art LIKE ? OR ar.name LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category) {
    $sql .= ' AND a.classification_id = ?';
    $params[] = $category;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$artworks = $stmt->fetchAll();

$artists = $pdo->query('SELECT * FROM Artist')->fetchAll();
$classifications = $pdo->query('SELECT * FROM Classification')->fetchAll();

// Fetch available images
$gallery_images = glob('assets/img/*.{jpg,jpeg,png,gif}', GLOB_BRACE);

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage Artworks</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addArtworkModal">
        <i class="bi bi-plus-lg me-2"></i> Add New Artwork
    </button>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <form action="artworks.php" method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="Search by title, artist, or type..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select bg-light border-0">
                    <option value="">All Categories</option>
                    <?php foreach ($classifications as $cls): ?>
                        <option value="<?php echo $cls['classification_id']; ?>" <?php echo $category == $cls['classification_id'] ? 'selected' : ''; ?>><?php echo $cls['category_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="artworks.php" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Artist</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($artworks) > 0): ?>
                        <?php foreach ($artworks as $artwork): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo $artwork['image_path']; ?>" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo $artwork['title']; ?></div>
                                            <small class="text-muted">ID: #<?php echo $artwork['artwork_id']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo $artwork['artist_name'] ?: 'Unknown'; ?></td>
                                <td><span class="badge bg-info-subtle text-info border border-info-subtle"><?php echo $artwork['category_name'] ?: 'Uncategorized'; ?></span></td>
                                <td><?php echo $artwork['year_created']; ?></td>
                                <td><?php echo $artwork['type_of_art']; ?></td>
                                <td class="fw-bold text-primary">$<?php echo number_format($artwork['price'], 2); ?></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-2" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editArtworkModal<?php echo $artwork['artwork_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="actions/artwork_actions.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this artwork?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="artwork_id" value="<?php echo $artwork['artwork_id']; ?>">
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No artworks found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modals Rendered Outside Table -->
<?php foreach ($artworks as $artwork): ?>
    <div class="modal fade" id="editArtworkModal<?php echo $artwork['artwork_id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Artwork</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/artwork_actions.php" method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="artwork_id" value="<?php echo $artwork['artwork_id']; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Artwork Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo $artwork['title']; ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Year Created</label>
                                <input type="number" name="year_created" class="form-control" value="<?php echo $artwork['year_created']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type of Art</label>
                                <input type="text" name="type_of_art" class="form-control" value="<?php echo $artwork['type_of_art']; ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $artwork['price']; ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Artist</label>
                                <select name="artist_id" class="form-select">
                                    <option value="">Select Artist</option>
                                    <?php foreach ($artists as $artist): ?>
                                        <option value="<?php echo $artist['artist_id']; ?>" <?php echo $artwork['artist_id'] == $artist['artist_id'] ? 'selected' : ''; ?>><?php echo $artist['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select name="classification_id" class="form-select">
                                    <option value="">Select Category</option>
                                    <?php foreach ($classifications as $cls): ?>
                                        <option value="<?php echo $cls['classification_id']; ?>" <?php echo $artwork['classification_id'] == $cls['classification_id'] ? 'selected' : ''; ?>><?php echo $cls['category_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Artwork Image</label>
                            <select name="image_path" class="form-select">
                                <option value="assets/img/default-art.jpg">Default Image</option>
                                <?php foreach ($gallery_images as $img): ?>
                                    <option value="<?php echo $img; ?>" <?php echo $artwork['image_path'] == $img ? 'selected' : ''; ?>><?php echo basename($img); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo $artwork['description']; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Extra Information</label>
                            <textarea name="extra_info" class="form-control" rows="3"><?php echo $artwork['extra_info']; ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Update Artwork</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Add Modal -->
<div class="modal fade" id="addArtworkModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Artwork</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/artwork_actions.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Artwork Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Mona Lisa" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Year Created</label>
                            <input type="number" name="year_created" class="form-control" placeholder="1503">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type of Art</label>
                            <input type="text" name="type_of_art" class="form-control" placeholder="e.g. Oil on panel">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Artist</label>
                            <select name="artist_id" class="form-select" required>
                                <option value="">Select Artist</option>
                                <?php foreach ($artists as $artist): ?>
                                    <option value="<?php echo $artist['artist_id']; ?>"><?php echo $artist['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="classification_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach ($classifications as $cls): ?>
                                    <option value="<?php echo $cls['classification_id']; ?>"><?php echo $cls['category_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Artwork Image</label>
                        <select name="image_path" class="form-select">
                            <option value="assets/img/default-art.jpg">Default Image</option>
                            <?php foreach ($gallery_images as $img): ?>
                                <option value="<?php echo $img; ?>"><?php echo basename($img); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Describe the artwork..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Extra Information</label>
                        <textarea name="extra_info" class="form-control" rows="3" placeholder="Any additional notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Save Artwork</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
