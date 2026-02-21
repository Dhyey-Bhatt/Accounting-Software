<?php
$approvalNote = filter_input(INPUT_POST, 'approvalNote', FILTER_SANITIZE_STRING);
$approvalNoteNo = filter_input(INPUT_POST, 'approvalNoteNo', FILTER_SANITIZE_NUMBER_INT);
$date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
$expenseType = filter_input(INPUT_POST, 'expenseType', FILTER_SANITIZE_STRING);
$department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_STRING);
$financialYear = filter_input(INPUT_POST, 'financialYear', FILTER_SANITIZE_STRING);
$subjectOfWork = filter_input(INPUT_POST, 'subjectOfWork', FILTER_SANITIZE_STRING);
$defectLiabilityCompleted = filter_input(INPUT_POST, 'defectLiabilityCompleted', FILTER_SANITIZE_STRING);
$scope = filter_input(INPUT_POST, 'Scope', FILTER_SANITIZE_STRING); // Note the capitalization
$locationOfWork = filter_input(INPUT_POST, 'locationOfWork', FILTER_SANITIZE_STRING);
$boqReference = filter_input(INPUT_POST, 'boqReference', FILTER_SANITIZE_STRING);
$technicalJustification = filter_input(INPUT_POST, 'technicalJustification', FILTER_SANITIZE_STRING);
$reasonForUrgency = filter_input(INPUT_POST, 'reasonForUrgency', FILTER_SANITIZE_STRING);
$agencyName = filter_input(INPUT_POST, 'agencyName', FILTER_SANITIZE_STRING);
$agencyQualification = filter_input(INPUT_POST, 'agencyQualification', FILTER_SANITIZE_STRING);
$workDuration = filter_input(INPUT_POST, 'workDuration', FILTER_SANITIZE_STRING);
$wbsElement = filter_input(INPUT_POST, 'wbsElement', FILTER_SANITIZE_STRING);
// $workStatus = filter_input(INPUT_POST, 'workStatus', FILTER_SANITIZE_STRING);

$conn = new mysqli('localhost', 'root', '', 'form');
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// $sql = "INSERT INTO internal_approval (approvalNote, approvalNoteNo, date, expenseType, department, financialYear, subjectOfWork, defectLiabilityCompleted, scope, locationOfWork, boqReference, technicalJustification, reasonForUrgency, agencyName, agencyQualification, workDuration, wbsElement) 
//         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$sql = "INSERT INTO internal_approval (approvalNote, approvalNoteNo, date, expenseType, department, financialYear, subjectOfWork, defectLiabilityCompleted, scope, locationOfWork, boqReference, technicalJustification, reasonForUrgency, agencyName, agencyQualification, workDuration, wbsElement) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die('Prepare failed: ' . $conn->error);
}
$stmt->bind_param("sisssssssssssssss", $approvalNote, $approvalNoteNo, $date, $expenseType, $department, $financialYear, $subjectOfWork, $defectLiabilityCompleted, $scope, $locationOfWork, $boqReference, $technicalJustification, $reasonForUrgency, $agencyName, $agencyQualification, $workDuration, $wbsElement);

$execval = $stmt->execute();
if ($execval === false) {
    die('Execute failed: ' . $stmt->error);
}

echo "Thank you for submitting the form";
$stmt->close();
$conn->close();
