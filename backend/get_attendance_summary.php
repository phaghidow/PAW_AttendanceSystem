<?php
// Load all attendance files and return summary by course and group
$data_dir = __DIR__ . '/../data/';
$files = glob($data_dir . "attendance_*.json");

$summary = [];

if (!empty($files)) {
    foreach ($files as $file) {
        $attendance = json_decode(file_get_contents($file), true);
        $date = basename($file, '.json'); // e.g., attendance_2025-11-27

        foreach ($attendance as $record) {
            $course = $record['course_id'];
            $group = $record['group'] ?? 'N/A';
            $key = $course . '|' . $group;

            if (!isset($summary[$key])) {
                $summary[$key] = [
                    'course' => $course,
                    'group' => $group,
                    'dates' => []
                ];
            }

            if (!isset($summary[$key]['dates'][$date])) {
                $summary[$key]['dates'][$date] = [];
            }

            $summary[$key]['dates'][$date][] = [
                'student_id' => $record['student_id'],
                'status' => $record['status']
            ];
        }
    }
}

echo json_encode(array_values($summary));
