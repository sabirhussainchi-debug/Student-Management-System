<?php
require_once '../config/db.php';
requireLogin();

if (!isAdmin()) {
    header("Location: ../students.php?msg=unauthorized");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ../students.php?msg=deleted");
exit;