<?php


// Thi is --> SHARED NAVIGATION HEADER
// Included at the top of every page.
// Shows different nav links based on role.


// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// $pageTitle should be set by the including page
$pageTitle = $pageTitle ?? 'Student Job Portal';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | JobPortal</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ---- Thi is our Global Styles ---- */
        :root {
            --primary:   #1a56db;
            --secondary: #0e9f6e;
            --dark:      #111827;
            --light-bg:  #f3f4f6;
            --card-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        * { font-family: 'Poppins', sans-serif; }

        body {
            background: var(--light-bg);
            color: var(--dark);
            min-height: 100vh;
        }

        /* ---- for Navbar ---- */
        .navbar {
            background: #fff !important;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }

        .navbar-brand span {
            color: var(--secondary);
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.9rem;
            color: #374151 !important;
            padding: 0.5rem 0.9rem !important;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .nav-link:hover, .nav-link.active {
            background: #eff6ff;
            color: var(--primary) !important;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            font-weight: 500;
        }

        .btn-success {
            background: var(--secondary);
            border-color: var(--secondary);
            font-weight: 500;
        }

        /* ---- Cards ---- */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
            padding: 1rem 1.25rem;
        }

        /* ---- Badges ---- */
        .badge-pending  { background:#fef3c7; color:#92400e; }
        .badge-accepted { background:#d1fae5; color:#065f46; }
        .badge-rejected { background:#fee2e2; color:#991b1b; }

        /* ---- Alerts ---- */
        .alert { border-radius: 10px; font-size: 0.9rem; }

        /* ---- Page heading ---- */
        .page-header {
            padding: 1.5rem 0 1rem;
        }
        .page-header h2 {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }
        .page-header p { color: #6b7280; font-size: 0.9rem; margin: 0; }

        /* ---- Role Badge in Nav ---- */
        .role-badge {
            font-size: 0.72rem;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .role-student  { background:#dbeafe; color:#1e40af; }
        .role-employer { background:#fce7f3; color:#9d174d; }
        .role-admin    { background:#fef3c7; color:#92400e; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="/job_portal/index.php">
            <i class="bi bi-briefcase-fill me-1"></i>Job<span>Portal</span>
        </a>

        <!-- Mobile toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

                <?php if (!isLoggedIn()): ?>
                    <!-- Guest links -->
                    <li class="nav-item"><a class="nav-link" href="/job_portal/index.php"><i class="bi bi-house me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/job_portal/login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm ms-2 px-3" href="/job_portal/register.php">Register</a></li>

                <?php elseif (userRole() === 'student'): ?>
                    <!-- Student links -->
                    <li class="nav-item"><a class="nav-link" href="/job_portal/student/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/job_portal/student/browse_jobs.php"><i class="bi bi-search me-1"></i>Browse Jobs</a></li>
                    <li class="nav-item"><a class="nav-link" href="/job_portal/student/my_applications.php"><i class="bi bi-file-earmark-text me-1"></i>My Applications</a></li>
                    <li class="nav-item"><a class="nav-link" href="/job_portal/student/profile.php"><i class="bi bi-person-circle me-1"></i>My Profile</a></li>

                <?php elseif (userRole() === 'employer'): ?>
                    <!-- Employer links -->
                    <li class="nav-item"><a class="nav-link" href="/job_portal/employer/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/job_portal/employer/post_job.php"><i class="bi bi-plus-circle me-1"></i>Post Job</a></li>
                    <li class="nav-item"><a class="nav-link" href="/job_portal/employer/my_jobs.php"><i class="bi bi-briefcase me-1"></i>My Jobs</a></li>

                <?php elseif (userRole() === 'admin'): ?>
                    <!-- Admin links -->
                    <li class="nav-item"><a class="nav-link" href="/job_portal/admin/dashboard.php"><i class="bi bi-shield-check me-1"></i>Admin Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="/job_portal/admin/manage_users.php"><i class="bi bi-people me-1"></i>Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="/job_portal/admin/manage_jobs.php"><i class="bi bi-briefcase me-1"></i>Jobs</a></li>
                <?php endif; ?>

                <?php if (isLoggedIn()): ?>
                    <!-- Logged-in user info -->
                    <li class="nav-item ms-2 d-flex align-items-center gap-2">
                        <span class="role-badge role-<?= userRole() ?>"><?= userRole() ?></span>
                        <span class="fw-500 small text-muted"><?= htmlspecialchars(userName()) ?></span>
                        <a href="/job_portal/logout.php" class="btn btn-outline-danger btn-sm ms-1">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<!-- Flash Messages (success/error passed via session) -->
<?php if (!empty($_SESSION['success'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
