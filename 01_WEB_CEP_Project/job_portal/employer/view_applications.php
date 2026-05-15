<?php
// =============================================
// employer/view_applications.php  (UPDATED)
// Changes:
//  1. Shows applicant profile info (type, university, skills)
//  2. Resume download link if uploaded
//  3. Employer can add a note when updating status
//  4. View full profile in a modal
// =============================================

require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('employer');

$eid = userId();

// ── Handle status update + employer note ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['new_status'])) {

    $appId      = (int) $_POST['app_id'];
    $newStatus  = $_POST['new_status'];
    $empNote    = trim(htmlspecialchars($_POST['employer_note'] ?? ''));

    if (in_array($newStatus, ['accepted','rejected','pending'])) {
        $stmt = mysqli_prepare($conn,
            "UPDATE applications a
             JOIN jobs j ON a.job_id = j.id
             SET a.status = ?, a.employer_note = ?
             WHERE a.id = ? AND j.employer_id = ?");
        mysqli_stmt_bind_param($stmt, "ssii", $newStatus, $empNote, $appId, $eid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $_SESSION['success'] = "Application status updated.";
    }
    $redirect = isset($_GET['job']) ? "?job=" . (int)$_GET['job'] : "";
    header("Location: view_applications.php$redirect");
    exit();
}

// ── Filter by job ─────────────────────────────────────────────────────────
$jobFilter = isset($_GET['job']) ? (int)$_GET['job'] : 0;

// ── Fetch applications with full applicant profile ────────────────────────
$sql = "SELECT
            a.id, a.status, a.cover_note, a.resume_path,
            a.employer_note, a.applied_at,
            u.id AS applicant_id,
            u.full_name AS student_name,
            u.email AS student_email,
            u.profile_type, u.university, u.degree,
            u.semester, u.graduation_year,
            u.skills, u.experience, u.phone,
            u.profile_complete,
            j.title AS job_title, j.id AS job_id
        FROM applications a
        JOIN users u ON a.student_id = u.id
        JOIN jobs  j ON a.job_id = j.id
        WHERE j.employer_id = $eid AND j.is_deleted = 0";

if ($jobFilter > 0) $sql .= " AND j.id = $jobFilter";
$sql .= " ORDER BY a.applied_at DESC";
$apps = mysqli_query($conn, $sql);

// Employer's jobs for filter dropdown
$myJobs = mysqli_query($conn,
    "SELECT id, title FROM jobs WHERE employer_id = $eid AND is_deleted = 0");

$pageTitle = 'View Applications';
require_once '../includes/header.php';

// Profile type labels
$typeLabels = [
    'student'      => ['label' => 'Current Student', 'color' => 'text-bg-primary'],
    'graduate'     => ['label' => 'Fresh Graduate',  'color' => 'text-bg-success'],
    'professional' => ['label' => 'Professional',    'color' => 'text-bg-warning'],
    'other'        => ['label' => 'Other',           'color' => 'text-bg-secondary'],
];
?>

<div class="container py-4">

    <div class="page-header">
        <h2><i class="bi bi-people text-primary me-2"></i>Applications Received</h2>
        <p>Review applicant profiles, resumes and respond to candidates</p>
    </div>

    <!-- Filter -->
    <div class="card p-3 mb-4">
        <form method="GET" action="view_applications.php" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-500 mb-1">Filter by Job</label>
                <select name="job" class="form-select">
                    <option value="">All Jobs</option>
                    <?php while ($j = mysqli_fetch_assoc($myJobs)): ?>
                        <option value="<?= $j['id'] ?>"
                            <?= $jobFilter === $j['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($j['title']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="view_applications.php" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>

    <?php if (mysqli_num_rows($apps) === 0): ?>
        <div class="card text-center py-5 text-muted">
            <i class="bi bi-inbox" style="font-size:2.5rem;"></i>
            <p class="mt-3">No applications found.</p>
        </div>
    <?php else: ?>

        <!-- Application Cards — easier to read than a crowded table -->
        <div class="row g-3">
        <?php
        $appData = []; // store for modals
        while ($app = mysqli_fetch_assoc($apps)):
            $appData[] = $app;
            $t = $typeLabels[$app['profile_type'] ?? 'other'] ?? $typeLabels['other'];
        ?>
        <div class="col-md-6">
            <div class="card p-3 h-100">

                <!-- Top row: name + status -->
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="fw-bold mb-0"><?= htmlspecialchars($app['student_name']) ?></h6>
                        <small class="text-muted"><?= htmlspecialchars($app['student_email']) ?></small>
                    </div>
                    <span class="badge badge-<?= $app['status'] ?> px-2 py-1">
                        <?= ucfirst($app['status']) ?>
                    </span>
                </div>

                <!-- Profile type badge + job title -->
                <div class="d-flex flex-wrap gap-1 mb-2">
                    <?php if (!empty($app['profile_type'])): ?>
                        <span class="badge <?= $t['color'] ?>" style="font-size:0.7rem;">
                            <?= $t['label'] ?>
                        </span>
                    <?php endif; ?>
                    <span class="badge bg-light text-dark" style="font-size:0.7rem;">
                        <i class="bi bi-briefcase me-1"></i><?= htmlspecialchars($app['job_title']) ?>
                    </span>
                </div>

                <!-- Academic info -->
                <?php if (!empty($app['university'])): ?>
                <p class="small text-muted mb-1">
                    <i class="bi bi-building me-1"></i>
                    <?= htmlspecialchars($app['university']) ?>
                    <?= !empty($app['degree']) ? ' — ' . htmlspecialchars($app['degree']) : '' ?>
                    <?php if ($app['profile_type'] === 'student' && !empty($app['semester'])): ?>
                        (<?= htmlspecialchars($app['semester']) ?> Sem)
                    <?php elseif ($app['profile_type'] === 'graduate' && !empty($app['graduation_year'])): ?>
                        (Graduated <?= $app['graduation_year'] ?>)
                    <?php endif; ?>
                </p>
                <?php endif; ?>

                <!-- Skills -->
                <?php if (!empty($app['skills'])): ?>
                <div class="d-flex flex-wrap gap-1 mb-2">
                    <?php foreach(array_slice(explode(',', $app['skills']), 0, 4) as $skill): ?>
                        <span class="badge bg-light text-dark" style="font-size:0.68rem;">
                            <?= htmlspecialchars(trim($skill)) ?>
                        </span>
                    <?php endforeach; ?>
                    <?php if(count(explode(',', $app['skills'])) > 4): ?>
                        <span class="badge bg-light text-muted" style="font-size:0.68rem;">+more</span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Cover note preview -->
                <?php if (!empty($app['cover_note'])): ?>
                <p class="small text-secondary mb-2 fst-italic"
                   style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    "<?= htmlspecialchars($app['cover_note']) ?>"
                </p>
                <?php endif; ?>

                <!-- Employer note if exists -->
                <?php if (!empty($app['employer_note'])): ?>
                <div class="small p-2 mb-2 rounded" style="background:#f0fdf4; border-left:3px solid #0e9f6e;">
                    <strong>Your note:</strong> <?= htmlspecialchars($app['employer_note']) ?>
                </div>
                <?php endif; ?>

                <!-- Applied date -->
                <p class="small text-muted mb-2">
                    <i class="bi bi-clock me-1"></i>
                    Applied <?= date('d M Y', strtotime($app['applied_at'])) ?>
                </p>

                <!-- Action buttons -->
                <div class="d-flex flex-wrap gap-2 mt-auto">

                    <!-- View full profile modal -->
                    <button class="btn btn-outline-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#profileModal<?= $app['id'] ?>">
                        <i class="bi bi-person-lines-fill me-1"></i>Full Profile
                    </button>

                    <!-- Resume download -->
                    <?php if (!empty($app['resume_path'])): ?>
                        <a href="../uploads/resumes/<?= htmlspecialchars($app['resume_path']) ?>"
                           target="_blank"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-file-earmark-pdf me-1 text-danger"></i>Resume
                        </a>
                    <?php else: ?>
                        <span class="btn btn-outline-secondary btn-sm disabled" style="opacity:0.5;">
                            <i class="bi bi-file-earmark me-1"></i>No Resume
                        </span>
                    <?php endif; ?>

                    <!-- Status update -->
                    <button class="btn btn-sm btn-outline-success ms-auto"
                            data-bs-toggle="modal"
                            data-bs-target="#actionModal<?= $app['id'] ?>">
                        <i class="bi bi-pencil me-1"></i>Update Status
                    </button>
                </div>
            </div>
        </div>

        <!-- ── Full Profile Modal ── -->
        <div class="modal fade" id="profileModal<?= $app['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-person-circle text-primary me-2"></i>
                            <?= htmlspecialchars($app['student_name']) ?>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="small text-muted">Email</div>
                                <div class="fw-500"><?= htmlspecialchars($app['student_email']) ?></div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Phone</div>
                                <div class="fw-500"><?= htmlspecialchars($app['phone'] ?? '—') ?></div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Applicant Type</div>
                                <?php if (!empty($app['profile_type'])): ?>
                                    <span class="badge <?= $t['color'] ?>"><?= $t['label'] ?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($app['university'])): ?>
                            <div class="col-6">
                                <div class="small text-muted">University</div>
                                <div class="fw-500"><?= htmlspecialchars($app['university']) ?></div>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($app['degree'])): ?>
                            <div class="col-6">
                                <div class="small text-muted">Degree</div>
                                <div class="fw-500"><?= htmlspecialchars($app['degree']) ?></div>
                            </div>
                            <?php endif; ?>
                            <?php if ($app['profile_type'] === 'student' && !empty($app['semester'])): ?>
                            <div class="col-6">
                                <div class="small text-muted">Current Semester</div>
                                <div class="fw-500"><?= htmlspecialchars($app['semester']) ?></div>
                            </div>
                            <?php elseif ($app['profile_type'] === 'graduate' && !empty($app['graduation_year'])): ?>
                            <div class="col-6">
                                <div class="small text-muted">Graduation Year</div>
                                <div class="fw-500"><?= $app['graduation_year'] ?></div>
                            </div>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($app['skills'])): ?>
                        <div class="mb-3">
                            <div class="small text-muted mb-1">Skills</div>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach(explode(',', $app['skills']) as $skill): ?>
                                    <span class="badge bg-light text-dark">
                                        <?= htmlspecialchars(trim($skill)) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($app['experience'])): ?>
                        <div class="mb-3">
                            <div class="small text-muted mb-1">Experience / Background</div>
                            <p class="small mb-0"><?= nl2br(htmlspecialchars($app['experience'])) ?></p>
                        </div>
                        <?php endif; ?>

                        <div class="mb-0">
                            <div class="small text-muted mb-1">Cover Note</div>
                            <p class="small fst-italic mb-0">
                                "<?= htmlspecialchars($app['cover_note'] ?? '(No cover note provided)') ?>"
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <?php if (!empty($app['resume_path'])): ?>
                            <a href="../uploads/resumes/<?= htmlspecialchars($app['resume_path']) ?>"
                               target="_blank" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-file-earmark-pdf me-1"></i>Download Resume
                            </a>
                        <?php endif; ?>
                        <button type="button" class="btn btn-secondary btn-sm"
                                data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Update Status Modal ── -->
        <div class="modal fade" id="actionModal<?= $app['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-pencil text-primary me-2"></i>
                            Update — <?= htmlspecialchars($app['student_name']) ?>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST"
                          action="view_applications.php<?= $jobFilter ? '?job='.$jobFilter : '' ?>">
                        <div class="modal-body">
                            <input type="hidden" name="app_id" value="<?= $app['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label fw-500">New Status</label>
                                <div class="d-flex gap-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                               name="new_status" value="accepted"
                                               id="acc<?= $app['id'] ?>"
                                               <?= $app['status']==='accepted' ? 'checked':'' ?>>
                                        <label class="form-check-label text-success fw-500"
                                               for="acc<?= $app['id'] ?>">
                                            <i class="bi bi-check-circle me-1"></i>Accept
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                               name="new_status" value="rejected"
                                               id="rej<?= $app['id'] ?>"
                                               <?= $app['status']==='rejected' ? 'checked':'' ?>>
                                        <label class="form-check-label text-danger fw-500"
                                               for="rej<?= $app['id'] ?>">
                                            <i class="bi bi-x-circle me-1"></i>Reject
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                               name="new_status" value="pending"
                                               id="pend<?= $app['id'] ?>"
                                               <?= $app['status']==='pending' ? 'checked':'' ?>>
                                        <label class="form-check-label text-warning fw-500"
                                               for="pend<?= $app['id'] ?>">
                                            <i class="bi bi-clock me-1"></i>Keep Pending
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-500">
                                    Private Note
                                    <span class="text-muted small fw-normal">(optional — only you see this)</span>
                                </label>
                                <textarea name="employer_note" class="form-control" rows="2"
                                          placeholder="e.g. Strong candidate, called for interview..."
                                          ><?= htmlspecialchars($app['employer_note'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                    data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-check2 me-1"></i>Save Decision
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php endwhile; ?>
        </div>

    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
