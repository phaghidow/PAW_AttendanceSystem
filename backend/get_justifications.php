<?php
header('Content-Type: application/json');
include 'db_connect.php';

try {
    $stmt = $conn->prepare("SELECT j.id, j.student_id, u.name AS student_name, j.course_id, j.file_path, j.status 
                            FROM justifications j
                            JOIN users u ON j.student_id = u.id
                            ORDER BY j.id DESC");
    $stmt->execute();
    $justifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($justifications);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
