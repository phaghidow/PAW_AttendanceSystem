<?php
$studentsFile = 'students.json';
$today = date('Y-m-d');
$attendanceFile = "attendance_$today.json";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if attendance for today already exists
    if (file_exists($attendanceFile)) {
        echo "<h1>Attendance for today has already been taken.</h1>";
        echo "<a href='take_attendance.php'>Back</a>";
        exit;
    }

    // Load students
    if (!file_exists($studentsFile)) {
        echo "<h1>Error: students.json not found.</h1>";
        exit;
    }
    $students = json_decode(file_get_contents($studentsFile), true);
    if (!$students) {
        echo "<h1>Error: Invalid students.json.</h1>";
        exit;
    }

    // Collect attendance
    $attendance = [];
    foreach ($students as $student) {
        $student_id = $student['student_id'];
        $status = $_POST["status_$student_id"] ?? 'absent';
        $attendance[] = [
            'student_id' => $student_id,
            'status' => $status
        ];
    }

    // Save attendance
    file_put_contents($attendanceFile, json_encode($attendance, JSON_PRETTY_PRINT));

    echo "<h1>Attendance saved successfully for $today!</h1>";
    echo "<a href='take_attendance.php'>Take attendance again</a>";
} else {
    // Display form
    if (!file_exists($studentsFile)) {
        echo "<h1>Error: students.json not found.</h1>";
        exit;
    }
    $students = json_decode(file_get_contents($studentsFile), true);
    if (!$students) {
        echo "<h1>Error: Invalid students.json.</h1>";
        exit;
    }

    echo "<!DOCTYPE html><html><head><title>Take Attendance</title></head><body>";
    echo "<h1>Take Attendance for $today</h1>";
    echo "<form method='POST'>";
    foreach ($students as $student) {
        $student_id = $student['student_id'];
        $name = $student['name'];
        $group = $student['group'];
        echo "<p>$name (ID: $student_id, Group: $group)</p>";
        echo "<label><input type='radio' name='status_$student_id' value='present' checked> Present</label>";
        echo "<label><input type='radio' name='status_$student_id' value='absent'> Absent</label><br>";
    }
    echo "<button type='submit'>Submit Attendance</button>";
    echo "</form></body></html>";
}
?>
