<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (isLoggedIn()) redirectToDashboard();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim(htmlspecialchars($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    if (empty($email)) $errors[] = "Email is required.";
    if (empty($pass))  $errors[] = "Password is required.";

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, password, role, is_banned FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$user) {
            $errors[] = "No account found with this email.";
        } elseif ($user['is_banned']) {
            $errors[] = "Your account has been banned. Contact admin.";
        } elseif (!password_verify($pass, $user['password'])) {
            $errors[] = "Incorrect password.";
        } else {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['success']   = "Welcome back, " . $user['full_name'] . "!";
            redirectToDashboard();
        }
    }
}

$pageTitle = 'Login';
require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-box-arrow-in-right text-primary" style="font-size:2.5rem;"></i>
                    <h4 class="fw-bold mt-2 mb-0">Welcome Back</h4>
                    <p class="text-muted small mt-1">Login to your JobPortal account</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach($errors as $e): ?>
                            <div><i class="bi bi-x-circle me-1"></i><?= $e ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label class="form-label fw-500">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control"
                                   placeholder="you@email.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-500">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Your password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </form>

                <hr>
                <p class="text-center mb-0 small">
                    Don't have an account?
                    <a href="register.php" class="text-primary fw-bold">Register here</a>
                </p>

                
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
