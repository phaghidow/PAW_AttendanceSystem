<?php
session_start();
include 'auth_guard.php';
include 'db_connect.php';

require_role(['admin']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $role = 'student'; // par défaut student

    // Validation simple
    if (empty($name) || empty($email)) {
        die("Nom et email sont requis.");
    }

    // Vérifier si l'étudiant existe déjà
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        die("Cet email existe déjà.");
    }

    // Insertion
    $stmt = $conn->prepare("INSERT INTO users (name, email, role, password) VALUES (?, ?, ?, ?)");
    $password = password_hash("123456", PASSWORD_DEFAULT); // mot de passe par défaut
    $stmt->execute([$name, $email, $role, $password]);

    echo "Étudiant ajouté avec succès !";
}
?>
 
