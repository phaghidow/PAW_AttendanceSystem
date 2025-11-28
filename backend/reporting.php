<?php
include 'db_connect.php';

$data_dir = __DIR__ . '/../data/';
$attendance_files = glob($data_dir . "attendance_session_*.json");

$report = [];

foreach ($attendance_files as $file) {
    $attendance = json_decode(file_get_contents($file), true);
    foreach ($attendance as $record) {
        $course = $record['course_id'];
        $group = $record['group'];
        $status = $record['status'];

        if (!isset($report[$course])) $report[$course] = [];
        if (!isset($report[$course][$group])) $report[$course][$group] = ['present'=>0, 'absent'=>0];

        if ($status === 'present') $report[$course][$group]['present']++;
        else $report[$course][$group]['absent']++;
    }
}

header('Content-Type: application/json');
echo json_encode($report, JSON_PRETTY_PRINT);
