<?php
require_once 'config/db.php';
requireLogin();

if (!isAdmin()) {
    header("Location: students.php?msg=unauthorized");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$student = [
    'student_code' => '', 'full_name' => '', 'email' => '', 'phone' => '',
    'department' => '', 'year_level' => '1st Year', 'gpa' => '0.00', 'status' => 'Active', 'address' => ''
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if ($existing) $student = $existing;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_code = trim($_POST['student_code'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $year_level = trim($_POST['year_level'] ?? '');
    $gpa = (float)($_POST['gpa'] ?? 0);
    $status = $_POST['status'] ?? 'Active';
    $address = trim($_POST['address'] ?? '');

    if (!$student_code || !$full_name || !$email || !$department) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare("UPDATE students SET student_code=?, full_name=?, email=?, phone=?, department=?, year_level=?, gpa=?, status=?, address=? WHERE id=?");
                $stmt->execute([$student_code, $full_name, $email, $phone, $department, $year_level, $gpa, $status, $address, $id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO students (student_code, full_name, email, phone, department, year_level, gpa, status, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$student_code, $full_name, $email, $phone, $department, $year_level, $gpa, $status, $address]);
            }
            header("Location: students.php?msg=saved");
            exit;
        } catch (PDOException $e) {
            $error = 'Student code or email already exists.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Edit' : 'Add' ?> Student - Devixo SMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="loader-overlay" id="loader"><div class="spinner"></div></div>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand">Devixo SMS</div>
        <a href="index.php" class="nav-link">Dashboard</a>
        <a href="students.php" class="nav-link">Students</a>
        <a href="student_form.php" class="nav-link active">+ Add Student</a>
        <a href="auth/logout.php" class="nav-link">Logout</a>
    </aside>

    <main class="main">
        <div class="topbar">
            <h1><?= $id ? 'Edit Student' : 'Add New Student' ?></h1>
            <a href="students.php" class="btn btn-secondary">← Back to List</a>
        </div>

        <div class="card">
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <form method="POST" data-validate>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Student Code *</label>
                        <input type="text" name="student_code" class="form-control" required value="<?= e($student['student_code']) ?>" placeholder="STU-1007">
                    </div>
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" class="form-control" required value="<?= e($student['full_name']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" required value="<?= e($student['email']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= e($student['phone']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Department *</label>
                        <input type="text" name="department" class="form-control" required value="<?= e($student['department']) ?>" placeholder="Computer Science">
                    </div>
                    <div class="form-group">
                        <label>Year Level</label>
                        <select name="year_level" class="form-control">
                            <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $y): ?>
                                <option value="<?= $y ?>" <?= $student['year_level'] === $y ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>GPA (0.00 - 4.00)</label>
                        <input type="number" step="0.01" min="0" max="4" name="gpa" class="form-control" value="<?= e($student['gpa']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <?php foreach (['Active', 'Inactive', 'Graduated'] as $st): ?>
                                <option value="<?= $st ?>" <?= $student['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="3"><?= e($student['address']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><?= $id ? 'Update Student' : 'Save Student' ?></button>
            </form>
        </div>
    </main>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>