<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth_check.php';

redirect_if_logged_in();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // We use trim() to remove any accidental spaces
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $pdo->prepare('SELECT * FROM Admin WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin) {
            // Verify the password
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: index.php');
                exit();
            } else {
                $error = "Invalid password. (Debug: Database hash length " . strlen($admin['password']) . ")";
            }
        } else {
            $error = "Username '$username' not found in database.";
        }
    } else {
        $error = 'Please fill in all fields';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art Gallery | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; border-radius: 1.5rem; box-shadow: 0 1rem 3rem rgba(0,0,0,.175); overflow: hidden; }
        .login-img { background: url('https://images.unsplash.com/photo-1547826039-bfc35e0f1ea8?q=80&w=1000&auto=format&fit=crop') no-repeat center center; background-size: cover; min-height: 400px; }
        .btn-primary { padding: 0.8rem; border-radius: 0.8rem; font-weight: 600; background: #0d6efd; border: none; }
        .form-control { padding: 0.8rem; border-radius: 0.8rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="card login-card">
                    <div class="row g-0">
                        <div class="col-md-6 d-none d-md-block login-img"></div>
                        <div class="col-md-6 p-5 bg-white">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold"><i class="bi bi-palette-fill text-primary"></i> ArtGallery</h2>
                                <p class="text-muted">Admin Management System</p>
                            </div>
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger border-0 small py-2"><i class="bi bi-exclamation-circle me-2"></i><?php echo $error; ?></div>
                            <?php endif; ?>

                            <form action="login.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label small text-uppercase fw-bold text-muted">Username</label>
                                    <input type="text" name="username" class="form-control" placeholder="admin" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small text-uppercase fw-bold text-muted">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 mb-3 shadow">Login to Dashboard</button>
                                <div class="text-center small">
                                    <span class="text-muted">Forgot password? Contact IT Dept.</span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
