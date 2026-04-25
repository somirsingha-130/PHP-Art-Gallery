<?php
require_once '../includes/db_connect.php';
require_once 'includes/auth.php';
check_auth();

$user_id = $_SESSION['user_id'];
$page_title = 'Purchase History';

// Handle purchase
if (isset($_POST['buy_now'])) {
    $artwork_id = $_POST['artwork_id'];
    
    // Check if available
    $stmt = $pdo->prepare("SELECT price, availability FROM Artwork WHERE artwork_id = ?");
    $stmt->execute([$artwork_id]);
    $art = $stmt->fetch();
    
    if ($art && $art['availability'] == 'Available') {
        // Start transaction
        $pdo->beginTransaction();
        try {
            // Create purchase record
            $stmt = $pdo->prepare("INSERT INTO Purchase (user_id, artwork_id, amount, status) VALUES (?, ?, ?, 'Completed')");
            $stmt->execute([$user_id, $artwork_id, $art['price']]);
            
            // Update artwork status
            $stmt = $pdo->prepare("UPDATE Artwork SET availability = 'Sold' WHERE artwork_id = ?");
            $stmt->execute([$artwork_id]);
            
            $pdo->commit();
            $success_msg = "Purchase successful! Thank you for your support.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error_msg = "Error processing purchase: " . $e->getMessage();
        }
    } else {
        $error_msg = "Sorry, this artwork is no longer available.";
    }
}

// Get purchase history
$stmt = $pdo->prepare("SELECT p.*, a.title, a.image_path, ar.name as artist_name 
                      FROM Purchase p 
                      JOIN Artwork a ON p.artwork_id = a.artwork_id 
                      JOIN Artist ar ON a.artist_id = ar.artist_id 
                      WHERE p.user_id = ? 
                      ORDER BY p.purchase_date DESC");
$stmt->execute([$user_id]);
$purchases = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">My Purchases</h2>
    </div>
</div>

<?php if (isset($success_msg)): ?>
    <div class="alert alert-success shadow-sm mb-4"><?php echo $success_msg; ?></div>
<?php endif; ?>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger shadow-sm mb-4"><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="table-responsive p-3">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Artwork</th>
                            <th>Details</th>
                            <th>Date</th>
                            <th>Amount Paid</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($purchases)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No purchases found.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($purchases as $p): ?>
                            <tr>
                                <td style="width: 100px;">
                                    <img src="../<?php echo $p['image_path']; ?>" class="rounded shadow-sm" style="width: 80px; height: 60px; object-fit: cover;">
                                </td>
                                <td>
                                    <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($p['title']); ?></h6>
                                    <small class="text-muted">by <?php echo htmlspecialchars($p['artist_name']); ?></small>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($p['purchase_date'])); ?></td>
                                <td class="fw-bold text-success">$<?php echo number_format($p['amount'], 2); ?></td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <?php echo $p['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
