<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth_check.php';
require_login();

$stmt = $pdo->query('
    SELECT p.*, u.name as customer_name, a.title as artwork_title 
    FROM Purchase p
    JOIN Users u ON p.user_id = u.user_id
    JOIN Artwork a ON p.artwork_id = a.artwork_id
    ORDER BY p.purchase_date DESC
');
$purchases = $stmt->fetchAll();

$customers = $pdo->query('SELECT * FROM Users')->fetchAll();
$artworks = $pdo->query('SELECT * FROM Artwork')->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Sales & Purchases</h2>
    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addPurchaseModal">
        <i class="bi bi-cart-plus me-2"></i> Record New Sale
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Order #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Artwork</th>
                        <th>Amount</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($purchases) > 0): ?>
                        <?php foreach ($purchases as $purchase): ?>
                            <tr>
                                <td class="ps-4 text-muted">INV-<?php echo str_pad($purchase['purchase_id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($purchase['purchase_date'])); ?></td>
                                <td><span class="fw-bold"><?php echo $purchase['customer_name']; ?></span></td>
                                <td><?php echo $purchase['artwork_title']; ?></td>
                                <td class="fw-bold text-success">$<?php echo number_format($purchase['amount'], 2); ?></td>
                                <td class="text-end pe-4">
                                    <form action="actions/purchase_actions.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this record?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="purchase_id" value="<?php echo $purchase['purchase_id']; ?>">
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No purchase records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Sale Modal -->
<div class="modal fade" id="addPurchaseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Record New Sale</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/purchase_actions.php" method="POST" id="purchaseForm">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">Select Customer</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?php echo $customer['user_id']; ?>"><?php echo $customer['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Artwork</label>
                        <select name="artwork_id" id="artworkSelect" class="form-select" required>
                            <option value="">Select Artwork</option>
                            <?php foreach ($artworks as $artwork): ?>
                                <option value="<?php echo $artwork['artwork_id']; ?>" data-price="<?php echo $artwork['price']; ?>"><?php echo $artwork['title']; ?> ($<?php echo number_format($artwork['price'], 2); ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sale Amount ($)</label>
                        <input type="number" step="0.01" name="amount" id="saleAmount" class="form-control" placeholder="0.00" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-4">Confirm Sale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('artworkSelect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const price = selectedOption.getAttribute('data-price');
        if (price) {
            document.getElementById('saleAmount').value = price;
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
