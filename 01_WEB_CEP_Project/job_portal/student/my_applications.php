<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('student');

$sid = userId();

// Get all applications with job details, ordered newest first
$apps = mysqli_query($conn,
    "SELECT a.id, a.status, a.cover_note, a.applied_at,
            j.title, j.type, j.location, j.deadline,
            u.full_name AS employer_name
     FROM applications a
     JOIN jobs j ON a.job_id = j.id
     JOIN users u ON j.employer_id = u.id
     WHERE a.student_id = $sid
     ORDER BY a.applied_at DESC"
);

$pageTitle = 'My Applications';
require_once '../includes/header.php';
?>

<div class="container py-4">

    <div class="page-header">
        <h2><i class="bi bi-file-earmark-text text-primary me-2"></i>My Applications</h2>
        <p>Track the status of all your job applications</p>
    </div>

    <?php if (mysqli_num_rows($apps) === 0): ?>
        <div class="card text-center py-5 text-muted">
            <i class="bi bi-inbox" style="font-size:2.5rem;"></i>
            <p class="mt-3">You haven't applied to any jobs yet.</p>
            <a href="browse_jobs.php" class="btn btn-primary btn-sm mx-auto" style="width:fit-content;">
                Browse Jobs
            </a>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul me-2"></i>All Applications
                (<?= mysqli_num_rows($apps) ?> total)
            </div>
            <div class="card-body p-0">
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
                                <th>Applied On</th>
                                <th>Status</th>
                                <th>Cover Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; while ($app = mysqli_fetch_assoc($apps)): ?>
                            <tr>
                                <td class="px-3 text-muted"><?= $i++ ?></td>
                                <td class="fw-500"><?= htmlspecialchars($app['title']) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($app['employer_name']) ?></td>
                                <td>
                                    <span class="badge bg-light text-dark text-capitalize">
                                        <?= $app['type'] ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($app['location']) ?></td>
                                <td class="text-muted small"><?= date('d M Y', strtotime($app['deadline'])) ?></td>
                                <td class="text-muted small"><?= date('d M Y', strtotime($app['applied_at'])) ?></td>
                                <td>
                                    <span class="badge badge-<?= $app['status'] ?> px-2 py-1">
                                        <?= ucfirst($app['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($app['cover_note'])): ?>
                                        <button class="btn btn-outline-secondary btn-sm"
                                                data-bs-toggle="tooltip"
                                                title="<?= htmlspecialchars($app['cover_note']) ?>">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Enable Bootstrap tooltips
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el, { placement: 'left' });
});
</script>

<?php require_once '../includes/footer.php'; ?>
