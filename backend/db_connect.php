<?php
// db_connect.php — connexion à la base de données

$host = 'localhost';
$db   = 'attendance_system'; // adapte avec le nom de ta DB
$user = 'root';
$pass = ''; // ou ton mot de passe MySQL
$charset = 'utf8mb4';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion DB : " . $e->getMessage());
}
?>
