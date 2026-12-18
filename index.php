<?php
require_once 'config/db.php';
requireLogin();

$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$activeStudents = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'Active'")->fetchColumn();
$graduatedStudents = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'Graduated'")->fetchColumn();
$avgGpa = $pdo->query("SELECT ROUND(AVG(gpa), 2) FROM students")->fetchColumn() ?: '0.00';

$recentStudents = $pdo->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="loader-overlay" id="loader"><div class="spinner"></div></div>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand">Devixo SMS</div>
        <a href="index.php" class="nav-link active">Dashboard</a>
        <a href="students.php" class="nav-link">Students</a>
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
                <h1 style="display:inline-block; vertical-align:middle;">Dashboard</h1>
            </div>
            <form action="students.php" method="GET" class="search-bar">
                <input type="text" name="search" class="form-control" placeholder="Search students..." style="width:220px;">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Students</div>
                <div class="value"><?= $totalStudents ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Active Students</div>
                <div class="value" style="color:var(--success);"><?= $activeStudents ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Graduated</div>
                <div class="value" style="color:var(--primary);"><?= $graduatedStudents ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Average GPA</div>
                <div class="value"><?= $avgGpa ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Recent Registrations</h2>
                <a href="students.php" class="btn btn-secondary btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentStudents as $s): ?>
                            <tr>
                                <td><?= e($s['student_code']) ?></td>
                                <td><?= e($s['full_name']) ?></td>
                                <td><?= e($s['department']) ?></td>
                                <td><?= e($s['year_level']) ?></td>
                                <td><span class="badge badge-<?= strtolower(e($s['status'])) ?>"><?= e($s['status']) ?></span></td>
                                <td><a href="student_view.php?id=<?= $s['id'] ?>" class="btn btn-secondary btn-sm">View</a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$recentStudents): ?>
                            <tr><td colspan="6">No students registered yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>