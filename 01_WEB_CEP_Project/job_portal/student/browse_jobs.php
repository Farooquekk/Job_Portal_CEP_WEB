<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('student');

$sid = userId();

// Check if profile is complete
$r = mysqli_query($conn, "SELECT profile_complete FROM users WHERE id = $sid");
$profileComplete = mysqli_fetch_assoc($r)['profile_complete'];

// Search & Filter
$search     = trim($_GET['search'] ?? '');
$typeFilter = $_GET['type'] ?? '';

$sql = "SELECT j.*, u.full_name AS employer_name
        FROM jobs j JOIN users u ON j.employer_id = u.id
        WHERE j.is_deleted = 0 AND j.deadline >= CURDATE()";

if (!empty($search)) {
    $s = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (j.title LIKE '%$s%' OR j.location LIKE '%$s%' OR j.description LIKE '%$s%')";
}
if (in_array($typeFilter, ['part-time','internship','full-time'])) {
    $t = mysqli_real_escape_string($conn, $typeFilter);
    $sql .= " AND j.type = '$t'";
}
$sql .= " ORDER BY j.created_at DESC";
$jobs = mysqli_query($conn, $sql);

// Already applied IDs
$appliedResult = mysqli_query($conn, "SELECT job_id FROM applications WHERE student_id = $sid");
$appliedIds = [];
while ($row = mysqli_fetch_assoc($appliedResult)) $appliedIds[] = $row['job_id'];

// ── Handle Apply POST ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_job_id'])) {

    $jobId     = (int) $_POST['apply_job_id'];
    $coverNote = trim(htmlspecialchars($_POST['cover_note'] ?? ''));
    $resumePath = null;

    if (in_array($jobId, $appliedIds)) {
        $_SESSION['error'] = "You have already applied for this job.";
        header("Location: browse_jobs.php"); exit();
    }

    // Handle resume upload
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $file    = $_FILES['resume'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($ext !== 'pdf' || $file['type'] !== 'application/pdf') {
            $_SESSION['error'] = "Resume must be a PDF file.";
            header("Location: browse_jobs.php"); exit();
        }
        if ($file['size'] > $maxSize) {
            $_SESSION['error'] = "Resume must be smaller than 2MB.";
            header("Location: browse_jobs.php"); exit();
        }

        $uploadDir = '../uploads/resumes/';
        $safeFile  = 'resume_' . $sid . '_' . $jobId . '_' . time() . '.pdf';

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $safeFile)) {
            $resumePath = $safeFile;
        } else {
            $_SESSION['error'] = "Failed to upload resume. Check folder permissions.";
            header("Location: browse_jobs.php"); exit();
        }
    }

    $stmt = mysqli_prepare($conn,
        "INSERT INTO applications (student_id, job_id, cover_note, resume_path) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiss", $sid, $jobId, $coverNote, $resumePath);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Application submitted successfully!";
    } else {
        $_SESSION['error'] = "Failed to apply. Please try again.";
    }
    mysqli_stmt_close($stmt);
    header("Location: browse_jobs.php"); exit();
}

$pageTitle = 'Browse Jobs';
require_once '../includes/header.php';
?>

<div class="container py-4">

    <div class="page-header">
        <h2><i class="bi bi-search text-primary me-2"></i>Browse Jobs</h2>
        <p>Find part-time jobs and internships that match your skills</p>
    </div>

    <?php if (!$profileComplete): ?>
    <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Profile incomplete!</strong>
            Employers see your profile when you apply. Complete it to improve your chances.
        </div>
        <a href="profile.php" class="btn btn-warning btn-sm fw-bold">
            <i class="bi bi-person-fill me-1"></i>Complete Profile
        </a>
    </div>
    <?php endif; ?>

    <!-- Search & Filter -->
    <div class="card p-3 mb-4">
        <form method="GET" action="browse_jobs.php" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-500 mb-1">Search</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Job title, location, keyword..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-500 mb-1">Type</label>
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="part-time"  <?= $typeFilter==='part-time'  ? 'selected':'' ?>>Part-Time</option>
                    <option value="internship" <?= $typeFilter==='internship' ? 'selected':'' ?>>Internship</option>
                    <option value="full-time"  <?= $typeFilter==='full-time'  ? 'selected':'' ?>>Full-Time</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="browse_jobs.php" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Job Listings -->
    <?php if (mysqli_num_rows($jobs) === 0): ?>
        <div class="card text-center py-5 text-muted">
            <i class="bi bi-inbox" style="font-size:2.5rem;"></i>
            <p class="mt-3">No jobs found. Try a different search.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php while ($job = mysqli_fetch_assoc($jobs)):
                $alreadyApplied = in_array($job['id'], $appliedIds);
                $deadlineDate   = date('d M Y', strtotime($job['deadline']));
                $typeColor = match($job['type']) {
                    'internship' => 'text-bg-info',
                    'part-time'  => 'text-bg-warning',
                    default      => 'text-bg-success'
                };
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge <?= $typeColor ?> text-capitalize"><?= $job['type'] ?></span>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i><?= $deadlineDate ?></small>
                    </div>
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($job['title']) ?></h5>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-building me-1"></i><?= htmlspecialchars($job['employer_name']) ?>
                    </p>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($job['location']) ?>
                    </p>
                    <p class="small text-secondary mb-3"
                       style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                        <?= htmlspecialchars($job['description']) ?>
                    </p>
                    <?php if ($alreadyApplied): ?>
                        <button class="btn btn-secondary btn-sm mt-auto" disabled>
                            <i class="bi bi-check-circle me-1"></i>Already Applied
                        </button>
                    <?php else: ?>
                        <button class="btn btn-primary btn-sm mt-auto"
                                data-bs-toggle="modal" data-bs-target="#applyModal"
                                data-jobid="<?= $job['id'] ?>"
                                data-jobtitle="<?= htmlspecialchars($job['title']) ?>">
                            <i class="bi bi-send me-1"></i>Apply Now
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Apply Modal — NOW with resume upload -->
<div class="modal fade" id="applyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-send me-2 text-primary"></i>Apply for
                    <span id="modalJobTitle"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <!-- enctype MUST be multipart/form-data for file uploads -->
            <form method="POST" action="browse_jobs.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="apply_job_id" id="modalJobId">

                    <div class="mb-3">
                        <label class="form-label fw-500">Cover Note <span class="text-danger">*</span></label>
                        <textarea name="cover_note" class="form-control" rows="3"
                                  placeholder="Why are you a good fit for this role? (2-3 sentences)"
                                  required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-500">
                            Resume / CV
                            <span class="text-muted small fw-normal">(optional, PDF only, max 2MB)</span>
                        </label>
                        <input type="file" name="resume" class="form-control"
                               accept=".pdf" id="resumeInput">
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Uploading a CV gives employers a complete picture of your background.
                        </div>
                    </div>

                    <?php if (!$profileComplete): ?>
                    <div class="alert alert-warning py-2 small mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Your profile is incomplete.
                        <a href="profile.php" target="_blank">Complete it</a> for better chances.
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const applyModal = document.getElementById('applyModal');
applyModal.addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('modalJobId').value          = btn.dataset.jobid;
    document.getElementById('modalJobTitle').textContent = btn.dataset.jobtitle;
    document.getElementById('resumeInput').value = ''; // clear on reopen
});
</script>

<?php require_once '../includes/footer.php'; ?>
