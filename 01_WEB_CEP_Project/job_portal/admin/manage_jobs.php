<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('admin');

// ---- Handle Delete ----
if (isset($_GET['delete'])) {
    $jid = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, "UPDATE jobs SET is_deleted = 1 WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $jid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $_SESSION['success'] = "Job listing removed successfully.";
    header("Location: manage_jobs.php");
    exit();
}

// ---- Search ----
$search = trim($_GET['search'] ?? '');
$sql = "SELECT j.*, u.full_name AS employer_name,
        (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS app_count
        FROM jobs j
        JOIN users u ON j.employer_id = u.id
        WHERE j.is_deleted = 0";

if (!empty($search)) {
    $s = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (j.title LIKE '%$s%' OR u.full_name LIKE '%$s%' OR j.location LIKE '%$s%')";
}
$sql .= " ORDER BY j.created_at DESC";
$jobs = mysqli_query($conn, $sql);

$pageTitle = 'Manage Jobs';
require_once '../includes/header.php';
?>

<div class="container py-4">

    <div class="page-header">
        <h2><i class="bi bi-briefcase text-primary me-2"></i>Manage Job Listings</h2>
        <p>Remove spam or fake job posts from the platform</p>
    </div>

    <!-- Search -->
    <div class="card p-3 mb-4">
        <form method="GET" action="manage_jobs.php" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-500 mb-1">Search Jobs</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Job title, employer, location..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
            <div class="col-md-2">
                <a href="manage_jobs.php" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="bi bi-list-ul me-2"></i>All Job Listings (<?= mysqli_num_rows($jobs) ?>)
        </div>
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($jobs) === 0): ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <p class="mt-2">No job listings found.</p>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background:#f9fafb;">
                        <tr>
                            <th class="px-3">#</th>
                            <th>Job Title</th>
                            <th>Employer</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Deadline</th>
                            <th>Applications</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($job = mysqli_fetch_assoc($jobs)):
                            $isExpired = $job['deadline'] < date('Y-m-d');
                        ?>
                        <tr>
                            <td class="px-3 text-muted"><?= $i++ ?></td>
                            <td class="fw-500"><?= htmlspecialchars($job['title']) ?></td>
                            <td class="text-muted small"><?= htmlspecialchars($job['employer_name']) ?></td>
                            <td>
                                <span class="badge bg-light text-dark text-capitalize">
                                    <?= $job['type'] ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= htmlspecialchars($job['location']) ?></td>
                            <td class="text-muted small"><?= date('d M Y', strtotime($job['deadline'])) ?></td>
                            <td class="text-center"><?= $job['app_count'] ?></td>
                            <td>
                                <?php if ($isExpired): ?>
                                    <span class="badge bg-secondary">Expired</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Active</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="manage_jobs.php?delete=<?= $job['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Remove this job listing permanently?')">
                                    <i class="bi bi-trash me-1"></i>Remove
                                </a>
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
