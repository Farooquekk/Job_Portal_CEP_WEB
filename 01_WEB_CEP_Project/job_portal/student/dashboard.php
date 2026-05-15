<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('student');

$sid = userId();

$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM applications WHERE student_id = $sid");
$totalApps = mysqli_fetch_assoc($r)['total'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE student_id=$sid AND status='pending'");
$pending = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE student_id=$sid AND status='accepted'");
$accepted = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE student_id=$sid AND status='rejected'");
$rejected = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM jobs WHERE is_deleted=0 AND deadline >= CURDATE()");
$availableJobs = mysqli_fetch_assoc($r)['c'];

$recentApps = mysqli_query($conn,
    "SELECT a.status, a.applied_at, j.title, j.type, j.location
     FROM applications a
     JOIN jobs j ON a.job_id = j.id
     WHERE a.student_id = $sid
     ORDER BY a.applied_at DESC LIMIT 5");

$pageTitle = 'Student Dashboard';
require_once '../includes/header.php';
?>

<div class="container py-4">
    <div class="page-header">
        <h2><i class="bi bi-speedometer2 text-primary me-2"></i>My Dashboard</h2>
        <p>Welcome back, <?= htmlspecialchars(userName()) ?>! Here's your overview.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem;color:#1a56db;"><?= $totalApps ?></div>
                <div class="small text-muted">Total Applied</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem;color:#92400e;"><?= $pending ?></div>
                <div class="small text-muted">Pending</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem;color:#065f46;"><?= $accepted ?></div>
                <div class="small text-muted">Accepted</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem;color:#991b1b;"><?= $rejected ?></div>
                <div class="small text-muted">Rejected</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card p-4" style="border-left:4px solid #1a56db;">
                <h6 class="fw-bold mb-1"><i class="bi bi-search text-primary me-2"></i>Browse Jobs</h6>
                <p class="text-muted small mb-2"><?= $availableJobs ?> active jobs available right now</p>
                <a href="browse_jobs.php" class="btn btn-primary btn-sm">Browse Now</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4" style="border-left:4px solid #0e9f6e;">
                <h6 class="fw-bold mb-1"><i class="bi bi-file-earmark-text text-success me-2"></i>My Applications</h6>
                <p class="text-muted small mb-2">Track the status of all your applications</p>
                <a href="my_applications.php" class="btn btn-success btn-sm">View All</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-clock-history me-2"></i>Recent Applications</span>
            <a href="my_applications.php" class="btn btn-outline-primary btn-sm">View All</a>
        </div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($recentApps) === 0): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <p class="mt-2">No applications yet. <a href="browse_jobs.php">Browse jobs</a> to get started!</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background:#f9fafb;">
                            <tr>
                                <th class="px-3">Job Title</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Applied On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($app = mysqli_fetch_assoc($recentApps)): ?>
                            <tr>
                                <td class="px-3 fw-500"><?= htmlspecialchars($app['title']) ?></td>
                                <td><span class="badge bg-light text-dark"><?= $app['type'] ?></span></td>
                                <td class="text-muted small"><?= htmlspecialchars($app['location']) ?></td>
                                <td class="text-muted small"><?= date('d M Y', strtotime($app['applied_at'])) ?></td>
                                <td>
                                    <span class="badge badge-<?= $app['status'] ?> px-2 py-1">
                                        <?= ucfirst($app['status']) ?>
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
