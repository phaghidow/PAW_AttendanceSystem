<?php
// test_login.php - Test script for login functionality
include 'db_connect.php';

echo "<h2>Testing Login with alice@example.com / 123</h2>";

// Simulate POST data
$_POST['email'] = 'alice@example.com';
$_POST['password'] = '123';

echo "<h3>POST data:</h3>";
echo "Email: " . $_POST['email'] . "<br>";
echo "Password: " . $_POST['password'] . "<br><br>";

// Include login.php logic
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'msg' => 'Méthode non autorisée.']);
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

echo "<h3>Extracted data:</h3>";
echo "Email: '$email'<br>";
echo "Password: '$password'<br><br>";

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'msg' => 'Email et mot de passe requis.']);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<h3>Database query result:</h3>";
    if (!$user) {
        echo "User not found<br>";
        echo json_encode(['success' => false, 'msg' => 'Utilisateur introuvable.']);
        exit;
    }

    echo "User found: " . print_r($user, true) . "<br><br>";

    // Vérification du mot de passe
    $passwordVerified = password_verify($password, $user['password']);
    echo "<h3>Password verification:</h3>";
    echo "Password verify result: " . ($passwordVerified ? 'true' : 'false') . "<br>";
    echo "Stored hash: " . $user['password'] . "<br><br>";

    if (!$passwordVerified) {
        echo json_encode(['success' => false, 'msg' => 'Mot de passe incorrect.']);
        exit;
    }

    // Stocker dans la session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['name'] = $user['name'];

    echo "<h3>Session data set:</h3>";
    echo "user_id: " . $_SESSION['user_id'] . "<br>";
    echo "role: " . $_SESSION['role'] . "<br>";
    echo "name: " . $_SESSION['name'] . "<br><br>";

    echo json_encode([
        'success' => true,
        'role' => $user['role'],
        'msg' => 'Connexion réussie'
    ]);
}
catch (Exception $e) {
    echo "<h3>Exception:</h3>";
    echo $e->getMessage() . "<br>";
    echo json_encode(['success' => false, 'msg' => 'Erreur serveur.']);
}
?>
