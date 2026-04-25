<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth_check.php';
require_login();

$search = $_GET['search'] ?? '';
$sql = 'SELECT * FROM Users';
$params = [];

if ($search) {
    $sql .= ' WHERE name LIKE ?';
    $params = ["%$search%"];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage Customers</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
        <i class="bi bi-person-plus me-2"></i> Add New Customer
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <form action="customers.php" method="GET" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="Search by name..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Search</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Customer Name</th>
                        <th>Address</th>
                        <th>Total Spent</th>
                        <th>Preferences</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($customers) > 0): ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td class="ps-4 text-muted">#<?php echo $customer['user_id']; ?></td>
                                <td><span class="fw-bold"><?php echo $customer['name']; ?></span></td>
                                <td><?php echo $customer['address']; ?></td>
                                <td class="fw-bold text-success">$<?php echo number_format($customer['total_amount_spent'], 2); ?></td>
                                <td><small class="text-muted"><?php echo $customer['preferences']; ?></small></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-2" 
                                             data-bs-toggle="modal" 
                                             data-bs-target="#editCustomerModal<?php echo $customer['user_id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="actions/customer_actions.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this customer?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="user_id" value="<?php echo $customer['user_id']; ?>">
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No customers found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modals Rendered Outside Table -->
<?php foreach ($customers as $customer): ?>
    <div class="modal fade" id="editCustomerModal<?php echo $customer['user_id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/customer_actions.php" method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="user_id" value="<?php echo $customer['user_id']; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $customer['name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2"><?php echo $customer['address']; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Preferences</label>
                            <input type="text" name="preferences" class="form-control" value="<?php echo $customer['preferences']; ?>">
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Add Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/customer_actions.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Street, City, Country"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preferences</label>
                        <input type="text" name="preferences" class="form-control" placeholder="e.g. Oil Paintings, Renaissance">
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Add Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
