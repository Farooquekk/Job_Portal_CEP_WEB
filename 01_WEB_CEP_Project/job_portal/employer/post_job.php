<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('employer');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title    = trim(htmlspecialchars($_POST['title'] ?? ''));
    $desc     = trim(htmlspecialchars($_POST['description'] ?? ''));
    $type     = $_POST['type'] ?? '';
    $location = trim(htmlspecialchars($_POST['location'] ?? ''));
    $deadline = $_POST['deadline'] ?? '';
    $eid      = userId();

    // Validate
    if (empty($title))    $errors[] = "Job title is required.";
    if (empty($desc))     $errors[] = "Description is required.";
    if (!in_array($type, ['part-time','internship','full-time']))
        $errors[] = "Select a valid job type.";
    if (empty($location)) $errors[] = "Location is required.";
    if (empty($deadline) || $deadline <= date('Y-m-d'))
        $errors[] = "Deadline must be a future date.";

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO jobs (employer_id, title, description, type, location, deadline)
             VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isssss", $eid, $title, $desc, $type, $location, $deadline);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Job posted successfully!";
            header("Location: my_jobs.php");
            exit();
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = 'Post a Job';
require_once '../includes/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="page-header">
                <h2><i class="bi bi-plus-circle text-primary me-2"></i>Post a New Job</h2>
                <p>Fill in the details below to create a new listing</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach($errors as $e): ?>
                        <div><i class="bi bi-x-circle me-1"></i><?= $e ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="card p-4">
                <form method="POST" action="post_job.php">

                    <div class="mb-3">
                        <label class="form-label fw-500">Job Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                               placeholder="e.g. Frontend Developer Intern"
                               value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-500">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="5"
                                  placeholder="Describe the role, responsibilities, and requirements..."
                                  required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Job Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="">Select type...</option>
                                <option value="part-time"  <?= ($_POST['type']??'')==='part-time'  ? 'selected':'' ?>>Part-Time</option>
                                <option value="internship" <?= ($_POST['type']??'')==='internship' ? 'selected':'' ?>>Internship</option>
                                <option value="full-time"  <?= ($_POST['type']??'')==='full-time'  ? 'selected':'' ?>>Full-Time</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Location <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control"
                                   placeholder="e.g. Karachi, Remote"
                                   value="<?= htmlspecialchars($_POST['location'] ?? '') ?>"
                                   required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-500">Application Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" class="form-control"
                               min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                               value="<?= htmlspecialchars($_POST['deadline'] ?? '') ?>"
                               required>
                        <div class="form-text">After this date, the listing will be hidden from students.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-1"></i>Post Job
                        </button>
                        <a href="my_jobs.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
