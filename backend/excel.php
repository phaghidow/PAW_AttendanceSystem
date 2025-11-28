<?php
require __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
include 'db_connect.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

$data_dir = __DIR__ . '/../data/';

if ($action === 'import_students') {
    if (!isset($_FILES['file'])) {
        echo json_encode(['status'=>'error','message'=>'Fichier manquant']);
        exit;
    }

    $file = $_FILES['file']['tmp_name'];
    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    // On suppose que les colonnes sont : ID | Name | Role
    foreach ($rows as $r) {
        $id = $r[0] ?? null;
        $name = $r[1] ?? null;
        $role = $r[2] ?? 'student';
        if ($id && $name) {
            // Insertion ou mise à jour
            $stmt = $conn->prepare("INSERT INTO users (id,name,role) VALUES (?, ?, ?)
                                    ON DUPLICATE KEY UPDATE name=?, role=?");
            $stmt->execute([$id,$name,$role,$name,$role]);
        }
    }
    echo json_encode(['status'=>'success','message'=>'Étudiants importés avec succès']);
    exit;
}

if ($action === 'export_students') {
    $stmt = $conn->query("SELECT id,name,role FROM users");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->fromArray(['ID','Name','Role'], NULL, 'A1');
    
    $rowIndex = 2;
    foreach ($students as $s) {
        $sheet->fromArray([$s['id'], $s['name'], $s['role']], NULL, 'A'.$rowIndex);
        $rowIndex++;
    }

    $filename = "students_export_".date('Y-m-d_H-i-s').".xlsx";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    $writer = IOFactory::createWriter($spreadsheet,'Xlsx');
    $writer->save('php://output');
    exit;
}

echo json_encode(['status'=>'error','message'=>'Action inconnue']);
