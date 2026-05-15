<?php
// =============================================
// student/profile.php
// APPLICANT PROFILE PAGE
// Works for: current students, graduates,
// professionals, or anyone applying for jobs.
// The form adapts based on profile_type selected.
// =============================================

require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('student');

$uid    = userId();
$errors = [];

// ── Fetch current profile data ────────────────────────────────────────────
$stmt = mysqli_prepare($conn,
    "SELECT full_name, email, profile_type, university, degree, semester,
            graduation_year, skills, experience, phone, profile_complete
     FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);
$profile = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

// ── Handle POST (form submission) ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $profileType    = $_POST['profile_type']    ?? '';
    $phone          = trim(htmlspecialchars($_POST['phone']          ?? ''));
    $university     = trim(htmlspecialchars($_POST['university']     ?? ''));
    $degree         = trim(htmlspecialchars($_POST['degree']         ?? ''));
    $semester       = trim(htmlspecialchars($_POST['semester']       ?? ''));
    $gradYear       = !empty($_POST['graduation_year']) ? (int)$_POST['graduation_year'] : null;
    $skills         = trim(htmlspecialchars($_POST['skills']         ?? ''));
    $experience     = trim(htmlspecialchars($_POST['experience']     ?? ''));

    // Validate
    $validTypes = ['student','graduate','professional','other'];
    if (!in_array($profileType, $validTypes))
        $errors[] = "Please select your applicant type.";
    if (empty($skills))
        $errors[] = "Please enter at least one skill.";

    // Students must have university & semester
    if ($profileType === 'student') {
        if (empty($university)) $errors[] = "University name is required for students.";
        if (empty($semester))   $errors[] = "Current semester is required for students.";
    }

    // Graduates must have graduation year
    if ($profileType === 'graduate') {
        if (empty($gradYear)) $errors[] = "Graduation year is required for graduates.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "UPDATE users SET
                profile_type    = ?,
                phone           = ?,
                university      = ?,
                degree          = ?,
                semester        = ?,
                graduation_year = ?,
                skills          = ?,
                experience      = ?,
                profile_complete = 1
             WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssssisii",
            $profileType, $phone, $university, $degree,
            $semester, $gradYear, $skills, $experience, $uid);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Profile updated successfully!";
            header("Location: profile.php");
            exit();
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }

    // Keep POST values on error
    $profile = array_merge($profile, [
        'profile_type'    => $profileType,
        'phone'           => $phone,
        'university'      => $university,
        'degree'          => $degree,
        'semester'        => $semester,
        'graduation_year' => $gradYear,
        'skills'          => $skills,
        'experience'      => $experience,
    ]);
}

$pageTitle = 'My Profile';
require_once '../includes/header.php';

// Profile type labels for display
$typeLabels = [
    'student'      => ['label' => 'Current Student',  'color' => 'text-bg-primary',   'icon' => 'bi-mortarboard'],
    'graduate'     => ['label' => 'Fresh Graduate',   'color' => 'text-bg-success',   'icon' => 'bi-patch-check'],
    'professional' => ['label' => 'Professional',     'color' => 'text-bg-warning',   'icon' => 'bi-briefcase'],
    'other'        => ['label' => 'Other',            'color' => 'text-bg-secondary', 'icon' => 'bi-person'],
];
?>

<div class="container py-4">

    <div class="page-header">
        <h2><i class="bi bi-person-circle text-primary me-2"></i>My Profile</h2>
        <p>Complete your profile so employers can learn more about you</p>
    </div>

    <!-- Profile incomplete warning -->
    <?php if (!$profile['profile_complete']): ?>
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Your profile is incomplete!</strong>
        Employers can see your profile when reviewing your application.
        A complete profile increases your chances of getting hired.
    </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach($errors as $e): ?>
            <div><i class="bi bi-x-circle me-1"></i><?= $e ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- ── LEFT: Profile summary card ── -->
        <div class="col-md-3">
            <div class="card p-4 text-center">
                <!-- Avatar -->
                <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;
                     background:linear-gradient(135deg,#1a56db,#0e9f6e);
                     display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-person-fill text-white" style="font-size:2.5rem;"></i>
                </div>

                <h6 class="fw-bold mb-1"><?= htmlspecialchars($profile['full_name']) ?></h6>
                <p class="text-muted small mb-2"><?= htmlspecialchars($profile['email']) ?></p>

                <?php if (!empty($profile['profile_type'])): 
                    $t = $typeLabels[$profile['profile_type']];
                ?>
                    <span class="badge <?= $t['color'] ?> mb-2">
                        <i class="<?= $t['icon'] ?> me-1"></i><?= $t['label'] ?>
                    </span>
                <?php endif; ?>

                <?php if ($profile['profile_complete']): ?>
                    <div class="badge bg-success mt-1">
                        <i class="bi bi-check-circle me-1"></i>Profile Complete
                    </div>
                <?php else: ?>
                    <div class="badge bg-warning text-dark mt-1">
                        <i class="bi bi-exclamation-circle me-1"></i>Incomplete
                    </div>
                <?php endif; ?>

                <?php if (!empty($profile['skills'])): ?>
                    <hr>
                    <p class="small fw-500 text-start mb-1">Skills</p>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach(explode(',', $profile['skills']) as $skill): ?>
                            <span class="badge bg-light text-dark" style="font-size:0.7rem;">
                                <?= htmlspecialchars(trim($skill)) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── RIGHT: Edit form ── -->
        <div class="col-md-9">
            <div class="card p-4">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-pencil-square text-primary me-2"></i>Edit Profile
                </h6>

                <form method="POST" action="profile.php">

                    <!-- ── Applicant Type ── -->
                    <div class="mb-3">
                        <label class="form-label fw-500">
                            I am a... <span class="text-danger">*</span>
                        </label>
                        <div class="row g-2">
                            <?php foreach($typeLabels as $val => $info): ?>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="profile_type"
                                       value="<?= $val ?>" id="type_<?= $val ?>"
                                       <?= ($profile['profile_type'] ?? '') === $val ? 'checked' : '' ?>
                                       onchange="toggleFields()">
                                <label class="btn btn-outline-primary w-100 py-2" for="type_<?= $val ?>">
                                    <i class="<?= $info['icon'] ?> d-block mb-1" style="font-size:1.2rem;"></i>
                                    <span style="font-size:0.75rem;"><?= $info['label'] ?></span>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- ── Contact ── -->
                    <div class="mb-3">
                        <label class="form-label fw-500">Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-phone"></i></span>
                            <input type="text" name="phone" class="form-control"
                                   placeholder="+92 300 0000000"
                                   value="<?= htmlspecialchars($profile['phone'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- ── Student/Graduate fields ── -->
                    <div id="academicFields">

                        <div class="mb-3">
                            <label class="form-label fw-500">
                                University / Institution
                                <span class="text-danger" id="uniRequired">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <input type="text" name="university" class="form-control"
                                       placeholder="e.g. Mehran University of Engineering"
                                       value="<?= htmlspecialchars($profile['university'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-500">Degree / Program</label>
                                <input type="text" name="degree" class="form-control"
                                       placeholder="e.g. BS Software Engineering"
                                       value="<?= htmlspecialchars($profile['degree'] ?? '') ?>">
                            </div>
                            <div class="col-md-3" id="semesterField">
                                <label class="form-label fw-500">
                                    Semester <span class="text-danger">*</span>
                                </label>
                                <select name="semester" class="form-select">
                                    <option value="">Select...</option>
                                    <?php
                                    $sems = ['1st','2nd','3rd','4th','5th','6th','7th','8th'];
                                    foreach($sems as $s):
                                    ?>
                                    <option value="<?= $s ?>"
                                        <?= ($profile['semester'] ?? '') === $s ? 'selected' : '' ?>>
                                        <?= $s ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3" id="gradYearField" style="display:none;">
                                <label class="form-label fw-500">
                                    Graduation Year <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="graduation_year" class="form-control"
                                       placeholder="e.g. 2024"
                                       min="2000" max="<?= date('Y') ?>"
                                       value="<?= htmlspecialchars($profile['graduation_year'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- ── Skills (everyone fills this) ── -->
                    <div class="mb-3">
                        <label class="form-label fw-500">
                            Skills <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="skills" class="form-control"
                               placeholder="e.g. PHP, MySQL, HTML, CSS, Bootstrap"
                               value="<?= htmlspecialchars($profile['skills'] ?? '') ?>">
                        <div class="form-text">
                            Separate skills with commas. These appear as tags on your profile.
                        </div>
                    </div>

                    <!-- ── Experience (graduates/professionals) ── -->
                    <div class="mb-4">
                        <label class="form-label fw-500">
                            Experience / Background
                            <span class="text-muted small fw-normal">(optional for students)</span>
                        </label>
                        <textarea name="experience" class="form-control" rows="3"
                                  placeholder="Briefly describe your work experience, internships, or projects..."
                                  ><?= htmlspecialchars($profile['experience'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check2-circle me-2"></i>Save Profile
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Show/hide fields based on applicant type selection
function toggleFields() {
    const selected = document.querySelector('input[name="profile_type"]:checked')?.value;

    const academicFields = document.getElementById('academicFields');
    const semesterField  = document.getElementById('semesterField');
    const gradYearField  = document.getElementById('gradYearField');

    if (selected === 'student') {
        academicFields.style.display = 'block';
        semesterField.style.display  = 'block';
        gradYearField.style.display  = 'none';
    } else if (selected === 'graduate') {
        academicFields.style.display = 'block';
        semesterField.style.display  = 'none';
        gradYearField.style.display  = 'block';
    } else if (selected === 'professional' || selected === 'other') {
        // Professionals don't need academic fields
        academicFields.style.display = 'none';
        semesterField.style.display  = 'none';
        gradYearField.style.display  = 'none';
    }
}

// Run on page load to set correct state
document.addEventListener('DOMContentLoaded', toggleFields);
</script>

<?php require_once '../includes/footer.php'; ?>
