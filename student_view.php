<?php
require_once 'config/db.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$s = $stmt->fetch();

if (!$s) {
    die("Student not found. <a href='students.php'>Go back</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - Devixo SMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand">Devixo SMS</div>
        <a href="index.php" class="nav-link">Dashboard</a>
        <a href="students.php" class="nav-link active">Students</a>
        <?php if (isAdmin()): ?><a href="student_form.php" class="nav-link">+ Add Student</a><?php endif; ?>
        <a href="auth/logout.php" class="nav-link">Logout</a>
    </aside>

    <main class="main">
        <div class="topbar">
            <h1>Student Details</h1>
            <div>
                <a href="students.php" class="btn btn-secondary">← Back</a>
                <?php if (isAdmin()): ?>
                    <a href="student_form.php?id=<?= $s['id'] ?>" class="btn btn-primary">Edit</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="detail-grid">
                <div class="detail-item"><div class="label">Student Code</div><div class="value"><?= e($s['student_code']) ?></div></div>
                <div class="detail-item"><div class="label">Full Name</div><div class="value"><?= e($s['full_name']) ?></div></div>
                <div class="detail-item"><div class="label">Email</div><div class="value"><?= e($s['email']) ?></div></div>
                <div class="detail-item"><div class="label">Phone</div><div class="value"><?= e($s['phone'] ?: 'N/A') ?></div></div>
                <div class="detail-item"><div class="label">Department</div><div class="value"><?= e($s['department']) ?></div></div>
                <div class="detail-item"><div class="label">Year Level</div><div class="value"><?= e($s['year_level']) ?></div></div>
                <div class="detail-item"><div class="label">GPA</div><div class="value"><?= e($s['gpa']) ?></div></div>
                <div class="detail-item"><div class="label">Status</div><div class="value"><span class="badge badge-<?= strtolower(e($s['status'])) ?>"><?= e($s['status']) ?></span></div></div>
                <div class="detail-item"><div class="label">Address</div><div class="value"><?= e($s['address'] ?: 'N/A') ?></div></div>
                <div class="detail-item"><div class="label">Registered On</div><div class="value"><?= date('M d, Y', strtotime($s['created_at'])) ?></div></div>
            </div>
        </div>
    </main>
</div>
</body>
</html>