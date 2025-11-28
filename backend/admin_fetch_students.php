<?php
include 'db_connect.php';

$stmt = $conn->query("SELECT id, name, email, role FROM users WHERE role='student'");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($students);
?>
