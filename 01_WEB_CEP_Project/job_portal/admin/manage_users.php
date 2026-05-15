<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

requireExactRole('admin');

// ---- Handle Ban / Unban ----
if (isset($_GET['ban']) || isset($_GET['unban'])) {
    $uid    = (int) ($_GET['ban'] ?? $_GET['unban']);
    $status = isset($_GET['ban']) ? 1 : 0;
    $action = $status ? 'banned' : 'unbanned';

    $stmt = mysqli_prepare($conn, "UPDATE users SET is_banned = ? WHERE id = ? AND role != 'admin'");
    mysqli_stmt_bind_param($stmt, "ii", $status, $uid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION['success'] = "User has been $action successfully.";
    header("Location: manage_users.php");
    exit();
}

// ---- Search ----
$search = trim($_GET['search'] ?? '');
$sql = "SELECT id, full_name, email, role, is_banned, created_at
        FROM users WHERE role != 'admin'";

if (!empty($search)) {
    $s = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (full_name LIKE '%$s%' OR email LIKE '%$s%')";
}
$sql .= " ORDER BY created_at DESC";
$users = mysqli_query($conn, $sql);

$pageTitle = 'Manage Users';
require_once '../includes/header.php';
?>

<div class="container py-4">

    <div class="page-header">
        <h2><i class="bi bi-people text-primary me-2"></i>Manage Users</h2>
        <p>View, ban, and unban student and employer accounts</p>
    </div>

    <!-- Search -->
    <div class="card p-3 mb-4">
        <form method="GET" action="manage_users.php" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-500 mb-1">Search Users</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Name or email..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
            <div class="col-md-2">
                <a href="manage_users.php" class="btn btn-outline-secondary w-100">Clear</a>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="bi bi-list-ul me-2"></i>All Users (<?= mysqli_num_rows($users) ?>)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background:#f9fafb;">
                        <tr>
                            <th class="px-3">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($u = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td class="px-3 text-muted"><?= $i++ ?></td>
                            <td class="fw-500"><?= htmlspecialchars($u['full_name']) ?></td>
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
                            <td>
                                <?php if ($u['is_banned']): ?>
                                    <a href="manage_users.php?unban=<?= $u['id'] ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Unban this user?')">
                                        <i class="bi bi-unlock me-1"></i>Unban
                                    </a>
                                <?php else: ?>
                                    <a href="manage_users.php?ban=<?= $u['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Ban this user? They will not be able to login.')">
                                        <i class="bi bi-slash-circle me-1"></i>Ban
                                    </a>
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
