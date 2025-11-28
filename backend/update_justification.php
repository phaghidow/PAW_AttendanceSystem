<?php
header('Content-Type: application/json');
include 'db_connect.php';

$justification_id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? '';

if (!$justification_id || !in_array($status, ['accepted','rejected'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Données invalides']);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE justifications SET status=? WHERE id=?");
    $stmt->execute([$status, $justification_id]);
    echo json_encode(['success' => true, 'message' => 'Statut mis à jour']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
