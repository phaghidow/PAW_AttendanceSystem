<?php
include '../db_connect.php';

$student_id = 1; // temporaire
$date = $_POST['date'] ?? '';
$reason = $_POST['reason'] ?? '';
$course_id = $_POST['course_id'] ?? '';

// Vérification
if (!$date || !$reason || !$course_id || !isset($_FILES['file'])) {
    die("Données manquantes.");
}

// Vérifier dossier
$dir = "../../data/justifs/";
if (!is_dir($dir)) mkdir($dir, 0777, true);

// Uploader fichier
$filename = $student_id . "_" . $date . "_" . basename($_FILES['file']['name']);
$target = $dir . $filename;

move_uploaded_file($_FILES['file']['tmp_name'], $target);

// Enregistrer en DB
$stmt = $conn->prepare("
    INSERT INTO justifications(student_id, course_id, date, reason, file, status)
    VALUES (?, ?, ?, ?, ?, 'pending')
");
$stmt->execute([$student_id, $course_id, $date, $reason, $filename]);

echo "Justification envoyée ✔";
