<?php
require __DIR__ . '/../vendor/autoload.php';
include 'db_connect.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Créer un nouveau classeur
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Présences');

// Entêtes
$sheet->setCellValue('A1', 'ID Étudiant')
      ->setCellValue('B1', 'Nom')
      ->setCellValue('C1', 'Cours')
      ->setCellValue('D1', 'Groupe')
      ->setCellValue('E1', 'Status')
      ->setCellValue('F1', 'Date');

// Récupérer toutes les présences dans le dossier data
$data_dir = __DIR__ . '/../data/';
$files = glob($data_dir . "attendance_*.json");

$rowNum = 2;

foreach ($files as $file) {
    $attendance = json_decode(file_get_contents($file), true);

    foreach ($attendance as $record) {
        // Récupérer nom de l'étudiant depuis DB
        $stmt = $conn->prepare("SELECT name FROM users WHERE id=?");
        $stmt->execute([$record['student_id']]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        $name = $student['name'] ?? 'Inconnu';

        $sheet->setCellValue("A$rowNum", $record['student_id'])
              ->setCellValue("B$rowNum", $name)
              ->setCellValue("C$rowNum", $record['course_id'])
              ->setCellValue("D$rowNum", $record['group'])
              ->setCellValue("E$rowNum", $record['status'])
              ->setCellValue("F$rowNum", date('Y-m-d', strtotime(str_replace('attendance_', '', basename($file, '.json')))));

        $rowNum++;
    }
}

// Export en Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="presences.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
