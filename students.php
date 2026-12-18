<?php
require_once 'config/db.php';
requireLogin();

$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 5; // Records per page
$offset = ($page - 1) * $limit;

$where = '';
$params = [];
if ($search !== '') {
    $where = "WHERE full_name LIKE ? OR student_code LIKE ? OR email LIKE ? OR department LIKE ?";
    $like = "%$search%";
    $params = [$like, $like, $like, $like];
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM students $where");
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$totalPages = max(1, ceil($totalRecords / $limit));

$sql = "SELECT * FROM students $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Student Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="loader-overlay" id="loader"><div class="spinner"></div></div>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand">Devixo SMS</div>
        <a href="index.php" class="nav-link">Dashboard</a>
        <a href="students.php" class="nav-link active">Students</a>
        <?php if (isAdmin()): ?>
            <a href="student_form.php" class="nav-link">+ Add Student</a>
        <?php endif; ?>
        <a href="auth/logout.php" class="nav-link">Logout</a>
        <div class="sidebar-footer">
            Signed in as <strong><?= e($_SESSION['full_name']) ?></strong><br>
            Role: <span class="badge badge-admin"><?= strtoupper(e($_SESSION['role'])) ?></span>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <button class="menu-toggle" id="menuToggle">☰</button>
                <h1 style="display:inline-block; vertical-align:middle;">Students</h1>
            </div>
            <?php if (isAdmin()): ?>
                <a href="student_form.php" class="btn btn-primary">+ Add Student</a>
            <?php endif; ?>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert <?= $_GET['msg'] === 'unauthorized' ? 'alert-error' : 'alert-success' ?>">
                <?php
                if ($_GET['msg'] === 'saved') echo 'Student record saved successfully.';
                elseif ($_GET['msg'] === 'deleted') echo 'Student record deleted successfully.';
                elseif ($_GET['msg'] === 'unauthorized') echo 'Only Admins can perform this action.';
                ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <form method="GET" class="search-bar" style="width:100%; max-width:450px;">
                    <input type="text" name="search" value="<?= e($search) ?>" class="form-control" placeholder="Search by name, code, email, or department...">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search): ?><a href="students.php" class="btn btn-secondary">Clear</a><?php endif; ?>
                </form>
                <span style="color:var(--muted); font-size:0.9rem;">Showing <?= count($students) ?> of <?= $totalRecords ?></span>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>GPA</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                            <tr>
                                <td><?= e($s['student_code']) ?></td>
                                <td><?= e($s['full_name']) ?></td>
                                <td><?= e($s['email']) ?></td>
                                <td><?= e($s['department']) ?></td>
                                <td><?= e($s['gpa']) ?></td>
                                <td><span class="badge badge-<?= strtolower(e($s['status'])) ?>"><?= e($s['status']) ?></span></td>
                                <td>
                                    <a href="student_view.php?id=<?= $s['id'] ?>" class="btn btn-secondary btn-sm">View</a>
                                    <?php if (isAdmin()): ?>
                                        <a href="student_form.php?id=<?= $s['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                        <button onclick="confirmDelete(<?= $s['id'] ?>, '<?= e(addslashes($s['full_name'])) ?>')" class="btn btn-danger btn-sm">Delete</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$students): ?>
                            <tr><td colspan="7">No matching students found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="<?= $i === $page ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>