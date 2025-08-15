<?php
$host = "localhost";
$dbname = "redspartan";
$username = "root"; // Change this if your MySQL username is different
$password = "";     // Change this if your MySQL password is set

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$office = $_POST['office'];

$sql = "SELECT report_table FROM office_reports WHERE office_name = ? OR office_name = 'All'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $office);
$stmt->execute();
$result = $stmt->get_result();

$tables = [];
while ($row = $result->fetch_assoc()) {
    $tables[] = $row['report_table'];
}

echo json_encode($tables);
?>
