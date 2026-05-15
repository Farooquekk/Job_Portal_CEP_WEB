<?php

// index.php - LANDING PAGE
// The first page visitors see.
// If logged in, redirect to their dashboard.


require_once 'includes/auth.php';

// If already logged in, go to dashboard
if (isLoggedIn()) {
    redirectToDashboard();
}

$pageTitle = 'Welcome';
require_once 'includes/header.php';
?>

<!-- HERO SECTION -->
<section style="background: linear-gradient(135deg, #1a56db 0%, #0e9f6e 100%); padding: 80px 0;">
    <div class="container text-center text-white">
        <div class="mb-3">
            <i class="bi bi-briefcase-fill" style="font-size: 3rem; opacity:0.9;"></i>
        </div>
        <h1 class="fw-700 mb-3" style="font-size: 2.5rem; font-weight: 700;">
            Find Jobs & Internships<br>Made for Students
        </h1>
        <p class="mb-4 opacity-75" style="font-size: 1.1rem; max-width: 520px; margin: 0 auto 1.5rem;">
            Connect with employers, apply for part-time jobs and internships, and track your applications - all in one place.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="register.php" class="btn btn-light btn-lg px-4 fw-600" style="font-weight:600; color: #1a56db;">
                <i class="bi bi-person-plus-fill me-2"></i>Get Started Free
            </a>
            <a href="login.php" class="btn btn-outline-light btn-lg px-4">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </a>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-2">How It Works</h2>
        <p class="text-center text-muted mb-5">Three simple steps to get started</p>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="mb-3">
                        <span style="background:#dbeafe; width:56px; height:56px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center;">
                            <i class="bi bi-person-plus-fill text-primary" style="font-size:1.5rem;"></i>
                        </span>
                    </div>
                    <h5 class="fw-bold">1. Register</h5>
                    <p class="text-muted small">Sign up as a Student or Employer. It takes less than a minute.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="mb-3">
                        <span style="background:#d1fae5; width:56px; height:56px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center;">
                            <i class="bi bi-search text-success" style="font-size:1.5rem;"></i>
                        </span>
                    </div>
                    <h5 class="fw-bold">2. Browse & Apply</h5>
                    <p class="text-muted small">Students browse job listings and apply with a short cover note.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="mb-3">
                        <span style="background:#fce7f3; width:56px; height:56px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center;">
                            <i class="bi bi-check-circle-fill" style="font-size:1.5rem; color:#9d174d;"></i>
                        </span>
                    </div>
                    <h5 class="fw-bold">3. Track Status</h5>
                    <p class="text-muted small">Track your application status — Pending, Accepted, or Rejected.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOR STUDENTS / EMPLOYERS -->
<section class="py-5" style="background:#fff;">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <div class="card p-4" style="border-left: 4px solid #1a56db;">
                    <h4 class="fw-bold mb-3"><i class="bi bi-mortarboard-fill text-primary me-2"></i>For Students</h4>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Browse verified job & internship listings</li>
                        <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Apply with a cover note in seconds</li>
                        <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Track all your applications in real-time</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>Filter by type, location & deadline</li>
                    </ul>
                    <a href="register.php?role=student" class="btn btn-primary mt-3">Register as Student</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-4" style="border-left: 4px solid #0e9f6e;">
                    <h4 class="fw-bold mb-3"><i class="bi bi-building text-success me-2"></i>For Employers</h4>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Post job & internship listings easily</li>
                        <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Manage and edit your listings</li>
                        <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>View all received applications</li>
                        <li><i class="bi bi-check2-circle text-primary me-2"></i>Accept or reject applicants with one click</li>
                    </ul>
                    <a href="register.php?role=employer" class="btn btn-success mt-3">Register as Employer</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
