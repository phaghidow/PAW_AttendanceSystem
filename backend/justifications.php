<?php
// Inclure la connexion à la base de données
include '../db_connect.php';

// ⚠️ Récupérer l'ID de l'étudiant à partir de la session (simulé ici, DOIT ÊTRE SÉCURISÉ)
$student_id = 1; // Remplacer par $_SESSION['user_id'] ou équivalent

// --- Configuration du répertoire d'upload ---
$data_dir = __DIR__ . '/../../data/justifications/';
if (!is_dir($data_dir)) {
    mkdir($data_dir, 0777, true);
}

// --- Récupération des données du formulaire ---
$session_date = $_POST['date'] ?? ''; // La date vient du champ caché 'just_date'
$course_id = $_POST['course_id'] ?? ''; // L'ID du cours vient du champ caché 'just_course'
$reason = $_POST['reason'] ?? '';
$file_path = null;

// Vérification des données essentielles
if (!$student_id || !$session_date || !$course_id || !$reason) {
    echo json_encode(['status' => 'error', 'message' => 'Données de justification incomplètes.']);
    exit;
}

// --- 1. Gestion de l'upload de fichier ---
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['file'];
    
    // Générer un nom de fichier unique et sécurisé (ex: 1_CS101_2025-11-28_timestamp.pdf)
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safe_filename = $student_id . '_' . $course_id . '_' . $session_date . '_' . time() . '.' . $extension;
    $target_file = $data_dir . $safe_filename;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        $file_path = $safe_filename;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erreur lors du déplacement du fichier.']);
        exit;
    }
}

// --- 2. Insertion dans la table justifications ---
try {
    // Préparer la requête d'insertion
    $stmt = $conn->prepare("
        INSERT INTO justifications (student_id, session_date, course_id, reason, file_path, status, submitted_at) 
        VALUES (:student_id, :session_date, :course_id, :reason, :file_path, 'pending', NOW())
    ");
    
    // Exécuter la requête
    $stmt->execute([
        'student_id' => $student_id,
        'session_date' => $session_date,
        'course_id' => $course_id,
        'reason' => $reason,
        'file_path' => $file_path
    ]);

    // Retourner la réponse de succès au Frontend
    echo "Justification soumise avec succès. En attente de validation.";

} catch (PDOException $e) {
    // En cas d'erreur SQL, afficher un message d'erreur
    error_log("DB Error: " . $e->getMessage());
    echo "Erreur serveur lors de l'enregistrement de la justification.";
}
?>