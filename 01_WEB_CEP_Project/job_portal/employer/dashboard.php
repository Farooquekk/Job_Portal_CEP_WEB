<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('employer');

$eid = userId();

// Count this employer's active jobs
$r = mysqli_query($conn,
    "SELECT COUNT(*) as c FROM jobs WHERE employer_id = $eid AND is_deleted = 0");
$totalJobs = mysqli_fetch_assoc($r)['c'];

// Count total applications received on employer's jobs
$r = mysqli_query($conn,
    "SELECT COUNT(*) as c FROM applications a
     JOIN jobs j ON a.job_id = j.id
     WHERE j.employer_id = $eid AND j.is_deleted = 0");
$totalApps = mysqli_fetch_assoc($r)['c'];

// Count pending applications
$r = mysqli_query($conn,
    "SELECT COUNT(*) as c FROM applications a
     JOIN jobs j ON a.job_id = j.id
     WHERE j.employer_id = $eid AND a.status = 'pending'");
$pendingApps = mysqli_fetch_assoc($r)['c'];

// Get 5 most recent applications on employer's jobs
$recentApps = mysqli_query($conn,
    "SELECT a.status, a.applied_at, u.full_name AS student_name, j.title
     FROM applications a
     JOIN jobs j ON a.job_id = j.id
     JOIN users u ON a.student_id = u.id
     WHERE j.employer_id = $eid
     ORDER BY a.applied_at DESC
     LIMIT 5"
);

$pageTitle = 'Employer Dashboard';
require_once '../includes/header.php';
?>

<div class="container py-4">

    <div class="page-header">
        <h2><i class="bi bi-speedometer2 text-primary me-2"></i>Employer Dashboard</h2>
        <p>Welcome, <?= htmlspecialchars(userName()) ?>! Manage your job listings and applications.</p>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem; color:#1a56db;"><?= $totalJobs ?></div>
                <div class="small text-muted">Active Job Listings</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem; color:#0e9f6e;"><?= $totalApps ?></div>
                <div class="small text-muted">Total Applications</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem; color:#92400e;"><?= $pendingApps ?></div>
                <div class="small text-muted">Pending Reviews</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3" style="border-left:4px solid #1a56db;">
                <h6 class="fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i>Post a Job</h6>
                <p class="text-muted small mb-2">Create a new job or internship listing</p>
                <a href="post_job.php" class="btn btn-primary btn-sm">Post Job</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3" style="border-left:4px solid #0e9f6e;">
                <h6 class="fw-bold"><i class="bi bi-briefcase text-success me-2"></i>My Jobs</h6>
                <p class="text-muted small mb-2">Edit or delete your posted listings</p>
                <a href="my_jobs.php" class="btn btn-success btn-sm">View Jobs</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3" style="border-left:4px solid #9d174d;">
                <h6 class="fw-bold"><i class="bi bi-people me-2" style="color:#9d174d;"></i>Applications</h6>
                <p class="text-muted small mb-2">Review and respond to applicants</p>
                <a href="view_applications.php" class="btn btn-sm" style="background:#fce7f3;color:#9d174d;">View All</a>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-clock-history me-2"></i>Recent Applications</span>
            <a href="view_applications.php" class="btn btn-outline-primary btn-sm">View All</a>
        </div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($recentApps) === 0): ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <p class="mt-2 small">No applications yet. Post a job to get started!</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background:#f9fafb;">
                            <tr>
                                <th class="px-3">Student</th>
                                <th>Job</th>
                                <th>Applied On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($a = mysqli_fetch_assoc($recentApps)): ?>
                            <tr>
                                <td class="px-3 fw-500"><?= htmlspecialchars($a['student_name']) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($a['title']) ?></td>
                                <td class="text-muted small"><?= date('d M Y', strtotime($a['applied_at'])) ?></td>
                                <td>
                                    <span class="badge badge-<?= $a['status'] ?> px-2 py-1">
                                        <?= ucfirst($a['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
