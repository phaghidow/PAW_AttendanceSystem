<?php
session_start();
include 'auth_guard.php';
include 'db_connect.php';

require_role(['admin']);
header("Content-Type: application/json");

$response = [];

// Statistiques globales
$stmt = $conn->query("
    SELECT 
        SUM(present) as total_present,
        SUM(absent) as total_absent,
        SUM(justified) as total_justified
    FROM attendance
");
$global = $stmt->fetch(PDO::FETCH_ASSOC);

$response['global'] = $global;

// Stats par cours
$stmt2 = $conn->query("
    SELECT c.name AS course, 
           SUM(a.present) AS present,
           SUM(a.absent) AS absent,
           SUM(a.justified) AS justified
    FROM attendance a
    JOIN courses c ON a.course_id = c.id
    GROUP BY c.id
");
$response['courses'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Top 5 étudiants les plus présents
$stmt3 = $conn->query("
    SELECT u.name,
           SUM(a.present) AS total_present
    FROM attendance a
    JOIN users u ON u.id = a.student_id
    GROUP BY u.id
    ORDER BY total_present DESC
    LIMIT 5
");
$response['top_students'] = $stmt3->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($response);
