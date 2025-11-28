<?php
require __DIR__ . '/../vendor/autoload.php';
include 'db_connect.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file']['tmp_name'];
    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    // Ignorer la première ligne (entêtes)
    for($i=1; $i<count($rows); $i++) {
        $row = $rows[$i];
        $id = $row[0];
        $name = $row[1];
        $email = $row[2];
        $role = $row[3] ?? 'student';

        $stmt = $conn->prepare("INSERT IGNORE INTO users (id, name, email, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id, $name, $email, $role]);
    }
    echo "Import terminé avec succès.";
} else {
    echo "Veuillez fournir un fichier Excel valide.";
}
