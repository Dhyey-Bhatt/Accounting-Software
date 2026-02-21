<?php
// Database connection
$host = 'localhost';
$db = 'form';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Get form data
$data = json_decode(file_get_contents('php://input'), true);

$approvalNoteNo = $data['approvalNoteNo'];

// Check if the approval note number exists
$stmt = $pdo->prepare('SELECT COUNT(*) FROM approvals WHERE approvalNoteNo = ?');
$stmt->execute([$approvalNoteNo]);
$count = $stmt->fetchColumn();

if ($count > 0) {
    // Update existing record
    $sql = "UPDATE approvals SET
                column1 = :value1,
                column2 = :value2,
                column3 = :value3,
                -- Add other columns here
                WHERE approvalNoteNo = :approvalNoteNo";
} else {
    // Insert new record
    $sql = "INSERT INTO approvals (
                approvalNoteNo,
                column1,
                column2,
                column3,
                -- Add other columns here
            ) VALUES (
                :approvalNoteNo,
                :value1,
                :value2,
                :value3
                -- Add other values here
            )";
}

$stmt = $pdo->prepare($sql);
$params = [
    ':approvalNoteNo' => $approvalNoteNo,
    ':value1' => $data['value1'],
    ':value2' => $data['value2'],
    ':value3' => $data['value3'],
    // Add other values here
];

try {
    $stmt->execute($params);
    echo json_encode(['status' => 'success']);
} catch (\PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
