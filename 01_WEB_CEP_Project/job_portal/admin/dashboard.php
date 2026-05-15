<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('admin');

// Count all stats
$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM users WHERE role='student'");
$totalStudents = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM users WHERE role='employer'");
$totalEmployers = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM jobs WHERE is_deleted=0");
$totalJobs = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM applications");
$totalApps = mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM users WHERE is_banned=1");
$totalBanned = mysqli_fetch_assoc($r)['c'];

// Recent users
$recentUsers = mysqli_query($conn,
    "SELECT id, full_name, email, role, is_banned, created_at
     FROM users WHERE role != 'admin'
     ORDER BY created_at DESC LIMIT 6");

$pageTitle = 'Admin Dashboard';
require_once '../includes/header.php';
?>

<div class="container py-4">

    <div class="page-header">
        <h2><i class="bi bi-shield-check text-primary me-2"></i>Admin Dashboard</h2>
        <p>Full system overview and management panel</p>
    </div>

    <!-- Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem; color:#1a56db;"><?= $totalStudents ?></div>
                <div class="small text-muted"><i class="bi bi-mortarboard me-1"></i>Students</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem; color:#0e9f6e;"><?= $totalEmployers ?></div>
                <div class="small text-muted"><i class="bi bi-building me-1"></i>Employers</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem; color:#9d174d;"><?= $totalJobs ?></div>
                <div class="small text-muted"><i class="bi bi-briefcase me-1"></i>Active Jobs</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 text-center">
                <div class="fw-bold" style="font-size:2rem; color:#92400e;"><?= $totalApps ?></div>
                <div class="small text-muted"><i class="bi bi-file-earmark me-1"></i>Applications</div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3" style="border-left:4px solid #1a56db;">
                <h6 class="fw-bold"><i class="bi bi-people text-primary me-2"></i>Manage Users</h6>
                <p class="text-muted small mb-2">Ban/unban students and employers. <?= $totalBanned ?> banned.</p>
                <a href="manage_users.php" class="btn btn-primary btn-sm">Manage Users</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3" style="border-left:4px solid #9d174d;">
                <h6 class="fw-bold"><i class="bi bi-briefcase me-2" style="color:#9d174d;"></i>Manage Jobs</h6>
                <p class="text-muted small mb-2">Remove spam or fake job listings</p>
                <a href="manage_jobs.php" class="btn btn-sm" style="background:#fce7f3;color:#9d174d;">
                    Manage Jobs
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3" style="border-left:4px solid #0e9f6e;">
                <h6 class="fw-bold"><i class="bi bi-graph-up text-success me-2"></i>System Health</h6>
                <p class="text-muted small mb-2">Total <?= $totalApps ?> applications across all jobs</p>
                <span class="badge bg-success">All Systems Normal</span>
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-person-lines-fill me-2"></i>Recently Registered Users</span>
            <a href="manage_users.php" class="btn btn-outline-primary btn-sm">View All</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background:#f9fafb;">
                        <tr>
                            <th class="px-3">Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($u = mysqli_fetch_assoc($recentUsers)): ?>
                        <tr>
                            <td class="px-3 fw-500"><?= htmlspecialchars($u['full_name']) ?></td>
                            <td class="text-muted small"><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="role-badge role-<?= $u['role'] ?>"><?= $u['role'] ?></span>
                            </td>
                            <td class="text-muted small"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <?php if ($u['is_banned']): ?>
                                    <span class="badge bg-danger">Banned</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Active</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
