<?php
// check_system.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>Vérification complète du système Attendance Management</h2>";

// Inclusion de la connexion DB
include 'db_connect.php';

// 1️⃣ Test de connexion à la base de données
echo "<h3>1️⃣ Test de connexion à la base de données</h3>";
try {
    $conn->query("SELECT 1");
    echo "<p style='color:green;'>✅ Connexion à la base OK</p>";
} catch (PDOException $e) {
    die("<p style='color:red;'>❌ Erreur de connexion : ".$e->getMessage()."</p>");
}

// 2️⃣ Vérification des tables essentielles
$tables = ['users', 'courses', 'attendance_sessions', 'attendance_records', 'justifications'];
echo "<h3>2️⃣ Vérification des tables</h3>";
foreach ($tables as $table) {
    try {
        $stmt = $conn->query("SELECT 1 FROM $table LIMIT 1");
        echo "<p style='color:green;'>✅ Table '$table' existe</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'>❌ Table '$table' manquante ou erreur : ".$e->getMessage()."</p>";
    }
}

// 3️⃣ Test rapide des scripts principaux
echo "<h3>3️⃣ Test des scripts principaux</h3>";

// get_courses.php (test direct via PDO)
echo "<strong>get_courses.php:</strong> ";
try {
    $stmt = $conn->query("SELECT * FROM courses LIMIT 1");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($courses) echo "<span style='color:green;'>✅ OK — données présentes</span>";
    else echo "<span style='color:orange;'>⚠ OK — table vide</span>";
} catch (Exception $e) {
    echo "<span style='color:red;'>❌ ".$e->getMessage()."</span>";
}
echo "<br>";

// add_student.php (test insertion temporaire)
echo "<strong>add_student.php (test ajout étudiant temporaire):</strong> ";
try {
    $stmt = $conn->prepare("INSERT INTO users (id, name, email, role, password) VALUES (?, ?, ?, ?, ?)");
    $tmpId = 999999;
    $stmt->execute([$tmpId, 'Test Student', 'test@student.com', 'student', password_hash('123', PASSWORD_DEFAULT)]);
    echo "<span style='color:green;'>✅ OK (étudiant ajouté temporairement)</span>";
    $conn->prepare("DELETE FROM users WHERE id=?")->execute([$tmpId]);
    echo " — Nettoyage OK";
} catch (Exception $e) {
    echo "<span style='color:red;'>❌ ".$e->getMessage()."</span>";
}
echo "<br>";

// take_attendance.php (vérifie simplement l’existence du fichier)
echo "<strong>take_attendance.php:</strong> ";
try {
    if (file_exists(__DIR__ . '/take_attendance.php')) echo "<span style='color:green;'>✅ Fichier OK</span>";
    else echo "<span style='color:red;'>❌ Fichier manquant</span>";
} catch (Exception $e) {
    echo "<span style='color:red;'>❌ ".$e->getMessage()."</span>";
}
echo "<br>";

// get_justifications.php (test direct via PDO)
echo "<strong>get_justifications.php:</strong> ";
try {
    $stmt = $conn->query("SELECT * FROM justifications LIMIT 1");
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($list) echo "<span style='color:green;'>✅ OK — données présentes</span>";
    else echo "<span style='color:orange;'>⚠ OK — table vide</span>";
} catch (Exception $e) {
    echo "<span style='color:red;'>❌ ".$e->getMessage()."</span>";
}
echo "<br>";

// add_justification.php (test insertion temporaire)
echo "<strong>add_justification.php (test insertion temporaire):</strong> ";
try {
    $stmt = $conn->prepare("INSERT INTO justifications (student_id, session_id, file_path, status) VALUES (?, ?, ?, ?)");
    $tmpStudent = 999999; // ID temporaire
    $stmt->execute([$tmpStudent, 1, 'test_file.pdf', 'pending']);
    echo "<span style='color:green;'>✅ OK (justification ajoutée temporairement)</span>";
    $conn->prepare("DELETE FROM justifications WHERE student_id=? AND file_path=?")->execute([$tmpStudent, 'test_file.pdf']);
    echo " — Nettoyage OK";
} catch (Exception $e) {
    echo "<span style='color:red;'>❌ ".$e->getMessage()."</span>";
}
echo "<br>";

// login.php (vérifie simplement l’existence du fichier)
echo "<strong>login.php:</strong> ";
try {
    if (file_exists('login.php')) echo "<span style='color:green;'>✅ Fichier OK</span>";
    else echo "<span style='color:red;'>❌ Fichier manquant</span>";
} catch (Exception $e) {
    echo "<span style='color:red;'>❌ ".$e->getMessage()."</span>";
}
echo "<br>";

echo "<h3>✅ Vérification complète terminée</h3>";
?>
