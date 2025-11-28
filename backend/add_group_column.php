 <?php
include 'db_connect.php';

try {
    $conn->exec("ALTER TABLE users ADD COLUMN `group` VARCHAR(10) DEFAULT NULL");
    echo "Group column added successfully.\n";
} catch (Exception $e) {
    echo "Error adding column: " . $e->getMessage() . "\n";
}

// Now update existing users with groups
$updates = [
    [1, 'G1'],
    [2, 'G2'],
    [3, 'G1'],
    [4, 'G2'],
    [5, 'G1'],
];

foreach ($updates as $update) {
    $stmt = $conn->prepare("UPDATE users SET `group` = ? WHERE id = ?");
    $stmt->execute([$update[1], $update[0]]);
}

echo "Groups updated for existing users.\n";
