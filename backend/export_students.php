<?php
require __DIR__ . '/../vendor/autoload.php';
include 'db_connect.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Étudiants');

// Entêtes
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Nom');
$sheet->setCellValue('C1', 'Email');
$sheet->setCellValue('D1', 'Rôle');

// Récupérer les étudiants
$stmt = $conn->query("SELECT id, name, email, role FROM users WHERE role='student'");
$row = 2;
while($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue("A$row", $student['id']);
    $sheet->setCellValue("B$row", $student['name']);
    $sheet->setCellValue("C$row", $student['email']);
    $sheet->setCellValue("D$row", $student['role']);
    $row++;
}

// Envoyer le fichier au navigateur
$filename = 'students_list.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
