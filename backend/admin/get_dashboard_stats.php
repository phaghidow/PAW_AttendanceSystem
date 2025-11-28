<?php
include '../db_connect.php';

$students = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'")->fetch()['count'];
$teachers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'professor'")->fetch()['count'];
$sessions_today = $conn->query("SELECT COUNT(*) as count FROM attendance_sessions WHERE session_date = CURDATE()")->fetch()['count'];

echo json_encode([
    'students' => $students,
    'teachers' => $teachers,
    'sessions_today' => $sessions_today
]);
