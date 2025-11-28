<?php
include 'db_connect.php';

// For professors, return all courses and groups
$stmt = $conn->query("SELECT DISTINCT course_id, `group` FROM courses");

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
