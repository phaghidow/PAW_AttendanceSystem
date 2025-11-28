<?php
include 'db_connect.php';

// Préparer un tableau pour stats par cours
$stats = [];

// Dossier des fichiers de présence
$data_dir = __DIR__ . '/../data/';
$files = glob($data_dir . "attendance_*.json");

foreach ($files as $file) {
    $attendance = json_decode(file_get_contents($file), true);

    foreach ($attendance as $record) {
        $course = $record['course_id'];
        $status = $record['status'];

        if (!isset($stats[$course])) {
            $stats[$course] = ['present' => 0, 'absent' => 0];
        }

        if ($status === 'present') {
            $stats[$course]['present']++;
        } else {
            $stats[$course]['absent']++;
        }
    }
}

// Retourner JSON pour frontend
header('Content-Type: application/json');
echo json_encode($stats);
