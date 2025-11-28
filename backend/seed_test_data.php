<?php
// seed_test_data.php
include 'db_connect.php';

echo "<h2>Insertion des données de test</h2>";

// Add group column if not exists
try {
    $conn->exec("ALTER TABLE users ADD COLUMN `group` VARCHAR(10) DEFAULT NULL");
} catch (Exception $e) {
    // Column might already exist
}

// 1️⃣ Étudiants
$students = [
    [1, 'Alice', 'alice@example.com', 'G1'],
    [2, 'Bob', 'bob@example.com', 'G2'],
    [3, 'Charlie', 'charlie@example.com', 'G1'],
    [4, 'Diana', 'diana@example.com', 'G2'],
    [5, 'Eve', 'eve@example.com', 'G1'],
];

foreach ($students as $s) {
    $stmt = $conn->prepare("INSERT IGNORE INTO users (id, name, email, role, `group`, password) VALUES (?, ?, ?, 'student', ?, ?)");
    $stmt->execute([$s[0], $s[1], $s[2], $s[3], password_hash('123', PASSWORD_DEFAULT)]);
}
echo "✅ Étudiants insérés<br>";

// 2️⃣ Professeurs
$teachers = [
    [101, 'Prof. John', 'john@example.com'],
    [102, 'Prof. Jane', 'jane@example.com'],
];
foreach ($teachers as $t) {
    $stmt = $conn->prepare("INSERT IGNORE INTO users (id, name, email, role, password) VALUES (?, ?, ?, 'professor', ?)");
    $stmt->execute([$t[0], $t[1], $t[2], password_hash('123', PASSWORD_DEFAULT)]);
}
echo "✅ Professeurs insérés<br>";

// 3️⃣ Cours
$courses = [
    [1, 'MATH', 'Math', 'G1'],
    [2, 'PHYS', 'Physique', 'G2'],
];
foreach ($courses as $c) {
    $stmt = $conn->prepare("INSERT IGNORE INTO courses (id, course_id, name, `group`) VALUES (?, ?, ?, ?)");
    $stmt->execute([$c[0], $c[1], $c[2], $c[3]]);
}
echo "✅ Cours insérés<br>";

// 4️⃣ Sessions
$sessions = [
    [1, 1, date('Y-m-d'), 'open'],
    [2, 2, date('Y-m-d'), 'open'],
];
foreach ($sessions as $s) {
    $stmt = $conn->prepare("INSERT IGNORE INTO attendance_sessions (id, course_id, session_date, status) VALUES (?, ?, ?, ?)");
    $stmt->execute($s);
}
echo "✅ Sessions insérées<br>";

// 5️⃣ Justifications
$justifications = [
    [1, 1, null, 'pending'], // student_id=1, session_id=1
    [2, 2, null, 'pending'], // student_id=2, session_id=2
];
foreach ($justifications as $j) {
    $stmt = $conn->prepare("INSERT IGNORE INTO justifications (student_id, session_id, file_path, status) VALUES (?, ?, ?, ?)");
    $stmt->execute($j);
}
echo "✅ Justifications insérées<br>";

echo "<h3>✅ Données de test insérées avec succès</h3>";
?>
