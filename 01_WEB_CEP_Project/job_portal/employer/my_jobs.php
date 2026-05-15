<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('employer');

$eid = userId();

// ---- Handle DELETE ----
if (isset($_GET['delete'])) {
    $delId = (int) $_GET['delete'];
    // Only delete if this employer owns this job
    $stmt = mysqli_prepare($conn,
        "UPDATE jobs SET is_deleted = 1 WHERE id = ? AND employer_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $delId, $eid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $_SESSION['success'] = "Job deleted successfully.";
    header("Location: my_jobs.php");
    exit();
}

// ---- Handle EDIT submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_job_id'])) {

    $jobId    = (int) $_POST['edit_job_id'];
    $title    = trim(htmlspecialchars($_POST['title'] ?? ''));
    $desc     = trim(htmlspecialchars($_POST['description'] ?? ''));
    $type     = $_POST['type'] ?? '';
    $location = trim(htmlspecialchars($_POST['location'] ?? ''));
    $deadline = $_POST['deadline'] ?? '';

    if (!empty($title) && !empty($desc) && !empty($location) && !empty($deadline)) {
        $stmt = mysqli_prepare($conn,
            "UPDATE jobs SET title=?, description=?, type=?, location=?, deadline=?
             WHERE id=? AND employer_id=?");
        mysqli_stmt_bind_param($stmt, "sssssii",
            $title, $desc, $type, $location, $deadline, $jobId, $eid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $_SESSION['success'] = "Job updated successfully!";
    } else {
        $_SESSION['error'] = "All fields are required.";
    }
    header("Location: my_jobs.php");
    exit();
}

// ---- Fetch this employer's jobs ----
$jobs = mysqli_query($conn,
    "SELECT j.*,
     (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS app_count
     FROM jobs j
     WHERE j.employer_id = $eid AND j.is_deleted = 0
     ORDER BY j.created_at DESC"
);

$pageTitle = 'My Jobs';
require_once '../includes/header.php';
?>

<div class="container py-4">

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2><i class="bi bi-briefcase text-primary me-2"></i>My Job Listings</h2>
            <p>Manage your posted jobs and internships</p>
        </div>
        <a href="post_job.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Post New Job
        </a>
    </div>

    <?php if (mysqli_num_rows($jobs) === 0): ?>
        <div class="card text-center py-5 text-muted">
            <i class="bi bi-briefcase" style="font-size:2.5rem;"></i>
            <p class="mt-3">No jobs posted yet.</p>
            <a href="post_job.php" class="btn btn-primary btn-sm mx-auto" style="width:fit-content;">
                Post Your First Job
            </a>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php while ($job = mysqli_fetch_assoc($jobs)):
                $isExpired = $job['deadline'] < date('Y-m-d');
            ?>
            <div class="col-md-6">
                <div class="card p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-light text-dark text-capitalize"><?= $job['type'] ?></span>
                        <?php if ($isExpired): ?>
                            <span class="badge bg-danger">Expired</span>
                        <?php else: ?>
                            <span class="badge bg-success">Active</span>
                        <?php endif; ?>
                    </div>

                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($job['title']) ?></h5>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($job['location']) ?>
                    </p>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-calendar3 me-1"></i>Deadline: <?= date('d M Y', strtotime($job['deadline'])) ?>
                    </p>
                    <p class="small mb-3">
                        <i class="bi bi-people me-1 text-primary"></i>
                        <strong><?= $job['app_count'] ?></strong> application(s) received
                    </p>

                    <div class="d-flex gap-2 mt-auto">
                        <a href="view_applications.php?job=<?= $job['id'] ?>"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-people me-1"></i>Applications
                        </a>
                        <button class="btn btn-outline-secondary btn-sm"
                                data-bs-toggle="modal" data-bs-target="#editModal"
                                data-jobid="<?= $job['id'] ?>"
                                data-title="<?= htmlspecialchars($job['title']) ?>"
                                data-desc="<?= htmlspecialchars($job['description']) ?>"
                                data-type="<?= $job['type'] ?>"
                                data-location="<?= htmlspecialchars($job['location']) ?>"
                                data-deadline="<?= $job['deadline'] ?>">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </button>
                        <a href="my_jobs.php?delete=<?= $job['id'] ?>"
                           class="btn btn-outline-danger btn-sm"
                           onclick="return confirm('Delete this job? This cannot be undone.')">
                            <i class="bi bi-trash me-1"></i>Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-pencil me-2 text-primary"></i>Edit Job
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="my_jobs.php">
                <div class="modal-body">
                    <input type="hidden" name="edit_job_id" id="editJobId">
                    <div class="mb-3">
                        <label class="form-label fw-500">Job Title</label>
                        <input type="text" name="title" id="editTitle" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-500">Description</label>
                        <textarea name="description" id="editDesc" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Type</label>
                            <select name="type" id="editType" class="form-select">
                                <option value="part-time">Part-Time</option>
                                <option value="internship">Internship</option>
                                <option value="full-time">Full-Time</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Location</label>
                            <input type="text" name="location" id="editLocation" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Deadline</label>
                            <input type="date" name="deadline" id="editDeadline" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Fill edit modal with job data
const editModal = document.getElementById('editModal');
editModal.addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('editJobId').value       = btn.dataset.jobid;
    document.getElementById('editTitle').value       = btn.dataset.title;
    document.getElementById('editDesc').value        = btn.dataset.desc;
    document.getElementById('editType').value        = btn.dataset.type;
    document.getElementById('editLocation').value    = btn.dataset.location;
    document.getElementById('editDeadline').value    = btn.dataset.deadline;
});
</script>

<?php require_once '../includes/footer.php'; ?>
