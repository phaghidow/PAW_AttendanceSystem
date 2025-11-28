<?php
include 'db_connect.php';

// On reçoit l'action : create / open / close / list
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if (!$action) {
    echo json_encode(['status' => 'error', 'message' => 'Action non définie']);
    exit;
}

$data_dir = __DIR__ . '/../data/';
if (!is_dir($data_dir)) mkdir($data_dir);

// Nom du fichier des sessions
$sessions_file = $data_dir . "sessions.json";

// Charger les sessions existantes
$sessions = [];
if (file_exists($sessions_file)) {
    $sessions = json_decode(file_get_contents($sessions_file), true);
}

// Fonction pour sauvegarder les sessions
function save_sessions($sessions, $file) {
    file_put_contents($file, json_encode($sessions, JSON_PRETTY_PRINT));
}

// --- Actions ---
if ($action === 'create') {
    $course = $_POST['course'] ?? '';
    $group = $_POST['group'] ?? '';
    $date = $_POST['date'] ?? date('Y-m-d');

    if (!$course || !$group) {
        echo json_encode(['status'=>'error','message'=>'Cours ou groupe manquant']);
        exit;
    }

    // Créer session
    $sessions[] = [
        'id' => uniqid(),
        'course' => $course,
        'group' => $group,
        'date' => $date,
        'status' => 'open' // Ouverte par défaut
    ];

    save_sessions($sessions, $sessions_file);
    echo json_encode(['status'=>'success','message'=>'Session créée']);
    exit;
}

if ($action === 'open' || $action === 'close') {
    $session_id = $_POST['id'] ?? '';
    if (!$session_id) {
        echo json_encode(['status'=>'error','message'=>'ID de session manquant']);
        exit;
    }

    foreach ($sessions as &$s) {
        if ($s['id'] === $session_id) {
            $s['status'] = $action === 'open' ? 'open' : 'closed';
            save_sessions($sessions, $sessions_file);
            echo json_encode(['status'=>'success','message'=>"Session $action"]);
            exit;
        }
    }

    echo json_encode(['status'=>'error','message'=>'Session introuvable']);
    exit;
}

if ($action === 'list') {
    // Retourner la liste des sessions
    echo json_encode($sessions);
    exit;
}

echo json_encode(['status'=>'error','message'=>'Action inconnue']);
