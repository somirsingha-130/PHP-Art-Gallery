<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth_check.php';
require_login();

$stmt = $pdo->query('SELECT * FROM Classification');
$classifications = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Artwork Classifications</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClassModal">
        <i class="bi bi-plus-lg me-2"></i> Add New Category
    </button>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Category Name</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($classifications) > 0): ?>
                                <?php foreach ($classifications as $cls): ?>
                                    <tr>
                                        <td class="ps-4 text-muted">#<?php echo $cls['classification_id']; ?></td>
                                        <td><span class="fw-bold"><?php echo $cls['category_name']; ?></span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-primary me-2" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editClassModal<?php echo $cls['classification_id']; ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="actions/class_actions.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="classification_id" value="<?php echo $cls['classification_id']; ?>">
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No categories found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 d-none d-md-block">
        <div class="card border-0 bg-light h-100 d-flex align-items-center justify-content-center">
            <div class="text-center p-5">
                <i class="bi bi-tags text-primary opacity-25" style="font-size: 5rem;"></i>
                <h4 class="mt-3 fw-bold text-muted">Organize Your Gallery</h4>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modals Rendered Outside Table -->
<?php foreach ($classifications as $cls): ?>
    <div class="modal fade" id="editClassModal<?php echo $cls['classification_id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/class_actions.php" method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="classification_id" value="<?php echo $cls['classification_id']; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="category_name" class="form-control" value="<?php echo $cls['category_name']; ?>" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Add Modal -->
<div class="modal fade" id="addClassModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/class_actions.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" class="form-control" placeholder="e.g. Modern Art" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
