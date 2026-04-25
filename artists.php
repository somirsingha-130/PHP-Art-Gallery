<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth_check.php';
require_login();

$search = $_GET['search'] ?? '';
$sql = 'SELECT * FROM Artist';
$params = [];

if ($search) {
    $sql .= ' WHERE name LIKE ? OR style_of_art LIKE ?';
    $params = ["%$search%", "%$search%"];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$artists = $stmt->fetchAll();

// Fetch available images
$gallery_images = glob('assets/img/*.{jpg,jpeg,png,gif}', GLOB_BRACE);

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage Artists</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addArtistModal">
        <i class="bi bi-plus-lg me-2"></i> Add New Artist
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <form action="artists.php" method="GET" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="Search by name or style..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Artist</th>
                        <th>Birthplace</th>
                        <th>Age</th>
                        <th>Style</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($artists) > 0): ?>
                        <?php foreach ($artists as $artist): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo $artist['image_path']; ?>" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo $artist['name']; ?></div>
                                            <small class="text-muted">ID: #<?php echo $artist['artist_id']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo $artist['birthplace']; ?></td>
                                <td><?php echo $artist['age']; ?></td>
                                <td><span class="badge bg-light text-dark border"><?php echo $artist['style_of_art']; ?></span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-2" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editArtistModal<?php echo $artist['artist_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="actions/artist_actions.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this artist and their artworks?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="artist_id" value="<?php echo $artist['artist_id']; ?>">
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No artists found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modals Rendered Outside Table -->
<?php foreach ($artists as $artist): ?>
    <div class="modal fade" id="editArtistModal<?php echo $artist['artist_id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Artist</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/artist_actions.php" method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="artist_id" value="<?php echo $artist['artist_id']; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Artist Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $artist['name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Birthplace</label>
                            <input type="text" name="birthplace" class="form-control" value="<?php echo $artist['birthplace']; ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Age</label>
                                <input type="number" name="age" class="form-control" value="<?php echo $artist['age']; ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Style of Art</label>
                            <input type="text" name="style_of_art" class="form-control" value="<?php echo $artist['style_of_art']; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Artist Image</label>
                            <select name="image_path" class="form-select">
                                <option value="assets/img/default-artist.jpg">Default Image</option>
                                <?php foreach ($gallery_images as $img): ?>
                                    <option value="<?php echo $img; ?>" <?php echo $artist['image_path'] == $img ? 'selected' : ''; ?>><?php echo basename($img); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Biography / Additional Info</label>
                            <textarea name="biography" class="form-control" rows="4"><?php echo $artist['biography']; ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Add Artist Modal -->
<div class="modal fade" id="addArtistModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Artist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/artist_actions.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Artist Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Leonardo da Vinci" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Birthplace</label>
                        <input type="text" name="birthplace" class="form-control" placeholder="e.g. Florence, Italy">
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" class="form-control" placeholder="67">
                        </div>
                    <div class="mb-3">
                        <label class="form-label">Style of Art</label>
                        <input type="text" name="style_of_art" class="form-control" placeholder="e.g. Renaissance">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Artist Image</label>
                        <select name="image_path" class="form-select">
                            <option value="assets/img/default-artist.jpg">Default Image</option>
                            <?php foreach ($gallery_images as $img): ?>
                                <option value="<?php echo $img; ?>"><?php echo basename($img); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Biography / Additional Info</label>
                        <textarea name="biography" class="form-control" rows="4" placeholder="Brief history of the artist..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Add Artist</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
