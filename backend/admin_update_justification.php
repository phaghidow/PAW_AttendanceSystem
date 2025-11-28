<?php
$justifications_file = __DIR__ . '/../data/justifications.json';
$data = json_decode(file_get_contents('php://input'), true);

if(file_exists($justifications_file)) {
    $justifications = json_decode(file_get_contents($justifications_file), true);
} else {
    die("Fichier de justifications introuvable.");
}

$index = $data['index'];
$status = $data['status'] ?? 'pending';

if(isset($justifications[$index])) {
    $justifications[$index]['status'] = $status;
    file_put_contents($justifications_file, json_encode($justifications, JSON_PRETTY_PRINT));
    echo "Statut mis à jour avec succès.";
} else {
    echo "Justification introuvable.";
}
?>
