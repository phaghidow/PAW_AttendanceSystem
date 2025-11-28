<?php
include 'db_connect.php';

$stmt = $conn->query('SELECT id, name, `group` FROM users WHERE role="student"');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Students:\n";
foreach ($users as $user) {
    echo $user['id'] . " - " . $user['name'] . " - " . $user['group'] . "\n";
}
