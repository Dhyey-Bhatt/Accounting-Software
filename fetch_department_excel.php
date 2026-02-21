<?php
// Replace with your actual database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "form";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Example query to fetch department-wise data from a table (replace with your actual query)
$sql = "SELECT * FROM department_data";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Generate Excel file using PHPExcel, PHPSpreadsheet, or any preferred library
    // Example using PHPExcel (adjust according to your library)
    require_once 'PHPExcel/Classes/PHPExcel.php';

    $objPHPExcel = new PHPExcel();

    // Set headers
    $objPHPExcel->getActiveSheet()->setCellValue('A1', 'Department');
    $objPHPExcel->getActiveSheet()->setCellValue('B1', 'Data Column 1');
    $objPHPExcel->getActiveSheet()->setCellValue('C1', 'Data Column 2');

    // Populate data rows
    $row = 2;
    while($row_data = $result->fetch_assoc()) {
        $objPHPExcel->getActiveSheet()->setCellValue('A'.$row, $row_data['department']);
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$row, $row_data['data_column_1']);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$row, $row_data['data_column_2']);
        $row++;
    }

    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
    $objPHPExcel->setActiveSheetIndex(0);

    // Redirect output to a client’s web browser (Excel2007)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="department_data.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');

    exit;
} else {
    echo "No data found";
}

$conn->close();
?>
