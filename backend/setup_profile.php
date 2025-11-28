<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'msg' => 'Méthode non autorisée.']);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'msg' => 'Utilisateur non connecté.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'] ?? '';
$group = $_POST['group'] ?? null;

if (empty($name)) {
    echo json_encode(['success' => false, 'msg' => 'Le nom est requis.']);
    exit;
}

try {
    // Update user information
    if ($group !== null) {
        // For students, update name and group
        $stmt = $conn->prepare("UPDATE users SET name = ?, `group` = ?, first_login = 0 WHERE id = ?");
        $stmt->execute([$name, $group, $user_id]);
    } else {
        // For professors and admins, update only name
        $stmt = $conn->prepare("UPDATE users SET name = ?, first_login = 0 WHERE id = ?");
        $stmt->execute([$name, $user_id]);
    }

    // Update session with new name
    $_SESSION['name'] = $name;

    // Verify the update by fetching the user data
    $stmt = $conn->prepare("SELECT name, email, role, `group`, first_login FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['success' => false, 'msg' => 'Utilisateur introuvable après mise à jour.']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'msg' => 'Profil configuré avec succès.',
        'user' => [
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'group' => $user['group'],
            'first_login' => $user['first_login']
        ]
    ]);
}
catch (Exception $e) {
    echo json_encode(['success' => false, 'msg' => 'Erreur serveur lors de la mise à jour du profil.']);
}
