<?php

//  USER REGISTRATION
// Handles GET (show form) and POST (process)
// Registers Students and Employers


require_once 'includes/auth.php';
require_once 'includes/db.php';

// If already logged in, go to dashboard
if (isLoggedIn()) redirectToDashboard();

$errors = [];
$success = '';

// Pre-fill role if passed in URL: register.php?role=student
$preRole = $_GET['role'] ?? '';

// ---- PROCESS FORM SUBMISSION ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Sanitizeing inputs (htmlspecialchars prevents XSS)
    $name  = trim(htmlspecialchars($_POST['full_name'] ?? ''));
    $email = trim(htmlspecialchars($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['confirm_password'] ?? '';
    $role  = $_POST['role'] ?? '';

    // 2. Validate
    if (empty($name))  $errors[] = "Full name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (strlen($pass) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($pass !== $pass2) $errors[] = "Passwords do not match.";
    if (!in_array($role, ['student', 'employer'])) $errors[] = "Please select a valid role.";

    // 3. Check email not already used
    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "This email is already registered. Please login.";
        }
        mysqli_stmt_close($stmt);
    }

    // 4. Insert into database
    if (empty($errors)) {
        // Hashing the password 
        $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hashedPass, $role);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Registration successful! Please login.";
            header("Location: login.php");
            exit();
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = 'Register';
require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus-fill text-primary" style="font-size: 2.5rem;"></i>
                    <h4 class="fw-bold mt-2 mb-0">Create an Account</h4>
                    <p class="text-muted small mt-1">Join JobPortal today - it's free</p>
                </div>

                <!-- Show validation errors -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach($errors as $e): ?>
                            <div><i class="bi bi-x-circle me-1"></i><?= $e ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php" novalidate>

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label class="form-label fw-500">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="full_name" class="form-control"
                                   placeholder="Your full name"
                                   value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                                   required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-500">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control"
                                   placeholder="you@email.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label fw-500">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Min 6 characters" required>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-3">
                        <label class="form-label fw-500">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="confirm_password" class="form-control"
                                   placeholder="Repeat password" required>
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-500">I am a...</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" value="student"
                                       id="roleStudent"
                                       <?= ($preRole === 'student' || ($_POST['role'] ?? '') === 'student') ? 'checked' : '' ?>>
                                <label class="btn btn-outline-primary w-100" for="roleStudent">
                                    <i class="bi bi-mortarboard me-1"></i>Student
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" value="employer"
                                       id="roleEmployer"
                                       <?= ($preRole === 'employer' || ($_POST['role'] ?? '') === 'employer') ? 'checked' : '' ?>>
                                <label class="btn btn-outline-success w-100" for="roleEmployer">
                                    <i class="bi bi-building me-1"></i>Employer
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-600">
                        <i class="bi bi-person-check-fill me-2"></i>Create Account
                    </button>
                </form>

                <hr>
                <p class="text-center mb-0 small">
                    Already have an account? <a href="login.php" class="text-primary fw-500">Login here</a>
                </p>
            </div>

        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
