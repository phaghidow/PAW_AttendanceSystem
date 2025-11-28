<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'msg' => 'Méthode non autorisée.']);
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'msg' => 'Email et mot de passe requis.']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['success' => false, 'msg' => 'Utilisateur introuvable.']);
        exit;
    }

    // Vérification du mot de passe
    if (!password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'msg' => 'Mot de passe incorrect.']);
        exit;
    }

    // Vérifier si c'est la première connexion
    $is_first_login = $user['first_login'] == 1;

    // Stocker dans la session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['first_login'] = $is_first_login;

    // Si c'est la première connexion, mettre à jour la base de données
    if ($is_first_login) {
        $stmt = $conn->prepare("UPDATE users SET first_login = 0 WHERE id = ?");
        $stmt->execute([$user['id']]);
    }

    echo json_encode([
        'success' => true,
        'role' => $user['role'],
        'first_login' => $is_first_login,
        'msg' => 'Connexion réussie'
    ]);
}
catch (Exception $e) {
    echo json_encode(['success' => false, 'msg' => 'Erreur serveur.']);
}
