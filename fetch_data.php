<?php
header('Content-Type: application/json');

$host = 'localhost'; 
$user = 'root'; 
$pass = ''; 
$db = 'form'; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Check if department parameter is set and not empty
if (isset($_GET['department']) && !empty($_GET['department'])) {
    $department = $conn->real_escape_string($_GET['department']); // Sanitize input
    $sql = "SELECT * FROM internal_approval WHERE department = '$department'";
} else {
    $sql = "SELECT * FROM internal_approval"; // Default query to fetch all data
}

$result = $conn->query($sql);

$data = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);

$conn->close();
?>

