<?php
include 'db_connect.php';

$course_id = $_GET['course_id'] ?? '';
$group = $_GET['group'] ?? '';

if (!$course_id || !$group) {
    echo json_encode(['error' => 'course_id and group required']);
    exit;
}

// Get students in this group (assuming all students in group are enrolled in the course)
$stmt = $conn->prepare("
    SELECT id, name
    FROM users
    WHERE `group` = ? AND role = 'student'
");
$stmt->execute([$group]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
