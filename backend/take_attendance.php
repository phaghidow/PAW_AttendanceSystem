<?php
include 'db_connect.php';

$session_id = $_POST['session_id'] ?? '';
$status = $_POST['status'] ?? [];

if (!$session_id || empty($status)) {
    echo "Données manquantes.";
    exit;
}

$data_dir = __DIR__ . '/../data/';
if (!is_dir($data_dir)) mkdir($data_dir);

// Charger les sessions
$sessions_file = $data_dir . "sessions.json";
$sessions = [];
if (file_exists($sessions_file)) {
    $sessions = json_decode(file_get_contents($sessions_file), true);
}

// Vérifier si session existe et est ouverte
$current_session = null;
foreach ($sessions as $s) {
    if ($s['id'] === $session_id) {
        $current_session = $s;
        break;
    }
}

if (!$current_session) {
    echo "Session introuvable.";
    exit;
}

if ($current_session['status'] !== 'open') {
    echo "Cette session est fermée. Impossible d’enregistrer la présence.";
    exit;
}

// Nom du fichier pour la session (unique)
$filename = $data_dir . "attendance_session_" . $session_id . ".json";

// Vérifier si fichier existe
if (file_exists($filename)) {
    echo "La présence pour cette session a déjà été prise.";
    exit;
}

// Préparer données
$attendance = [];
foreach ($status as $student_id => $s) {
    $attendance[] = [
        'student_id' => $student_id,
        'status' => $s,
        'course_id' => $current_session['course'],
        'group' => $current_session['group'],
        'session_id' => $session_id
    ];
}

// Sauvegarder
file_put_contents($filename, json_encode($attendance, JSON_PRETTY_PRINT));
echo "Présences enregistrées avec succès pour la session {$session_id}.";
