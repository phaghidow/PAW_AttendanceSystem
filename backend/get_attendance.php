<?php
include '../db_connect.php';

$student_id = 1;  // temporaire
$course_id = $_GET['course_id'];

$stmt = $conn->prepare("
    SELECT date, status
    FROM attendance
    WHERE student_id = ? AND course_id = ?
    ORDER BY date DESC
");
$stmt->execute([$student_id, $course_id]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
