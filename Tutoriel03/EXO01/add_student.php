<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $group = trim($_POST['group'] ?? '');

    // Validate
    $errors = [];
    if (empty($student_id) || !is_numeric($student_id)) {
        $errors[] = "Student ID must be a number.";
    }
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    if (empty($group)) {
        $errors[] = "Group is required.";
    }

    if (!empty($errors)) {
        echo "<h1>Errors:</h1><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul><a href='a.html'>Back</a>";
        exit;
    }

    // Load existing students
    $students = [];
    if (file_exists('students.json')) {
        $students = json_decode(file_get_contents('students.json'), true) ?? [];
    }

    // Check for duplicate student_id
    foreach ($students as $student) {
        if ($student['student_id'] == $student_id) {
            echo "<h1>Error: Student ID already exists.</h1><a href='a.html'>Back</a>";
            exit;
        }
    }

    // Add new student
    $students[] = [
        'student_id' => $student_id,
        'name' => $name,
        'group' => $group
    ];

    // Save back to students.json
    file_put_contents('students.json', json_encode($students, JSON_PRETTY_PRINT));

    // Display confirmation
    echo "<h1>Student added successfully!</h1>";
    echo "<p>Student ID: $student_id</p>";
    echo "<p>Name: $name</p>";
    echo "<p>Group: $group</p>";
    echo "<a href='a.html'>Back to form</a>";
} else {
    echo "<h1>Invalid request method.</h1>";
}
?>
