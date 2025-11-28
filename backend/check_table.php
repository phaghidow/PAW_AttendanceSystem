onigati<?php
include 'db_connect.php';

$stmt = $conn->query('DESCRIBE users');
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Users table columns:\n";
foreach ($columns as $col) {
    echo $col['Field'] . " - " . $col['Type'] . "\n";
}
