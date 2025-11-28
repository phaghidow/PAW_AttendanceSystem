<?php
include '../../backend/db_connect.php';

$data_dir = "../../data/";
$files = glob($data_dir . "attendance_*.json");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résumé des présences</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background-color: #eee; }
        button { padding: 5px 10px; margin-bottom: 10px; }
    </style>
</head>
<body>
<h2>Résumé des présences</h2>

<!-- Bouton Export Excel -->
<a href="../../backend/export_attendance.php" target="_blank">
    <button>Exporter Excel des présences</button>
</a>

<?php
if (empty($files)) {
    echo "<p>Aucune présence enregistrée pour le moment.</p>";
} else {
    foreach ($files as $file) {
        $attendance = json_decode(file_get_contents($file), true);
        echo "<h3>Fichier : " . basename($file) . "</h3>";
        echo "<table>";
        echo "<tr><th>Nom étudiant</th><th>Statut</th><th>Cours</th><th>Groupe</th></tr>";

        foreach ($attendance as $record) {
            $stmt = $conn->prepare("SELECT name FROM users WHERE id=?");
            $stmt->execute([$record['student_id']]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            $name = $student['name'] ?? "Inconnu";

            echo "<tr>";
            echo "<td>$name</td>";
            echo "<td>{$record['status']}</td>";
            echo "<td>{$record['course_id']}</td>";
            echo "<td>{$record['group']}</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
}
?>

</body>
</html>
