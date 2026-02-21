<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'form';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if (isset($_GET['approvalNoteNo'])) {
    $approvalNoteNo = $_GET['approvalNoteNo'];
    $sql = "SELECT * FROM internal_approval WHERE approvalNoteNo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $approvalNoteNo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(['success' => true, 'approvalNote' => $row['approvalNote'], 'date' => $row['date'], 'expenseType' => $row['expenseType'], 'department' => $row['department'], 'financialYear' => $row['financialYear'], 'subjectOfWork' => $row['subjectOfWork'], 'Scope' => $row['Scope'], 'locationOfWork' => $row['locationOfWork'], 'boqReference' => $row['boqReference'], 'technicalJustification' => $row['technicalJustification'], 'reasonForUrgency' => $row['reasonForUrgency'], 'agencyName' => $row['agencyName'], 'agencyQualification' => $row['agencyQualification'], 'workDuration' => $row['workDuration'], 'wbsElement' => $row['wbsElement']]);
    } else {
        echo json_encode(['success' => false]);
    }

    $stmt->close();
}

$conn->close();
