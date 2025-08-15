<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "redspartan");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "DB connection failed"]);
    exit;
}

$allowed_tables = ['campuspopulation', 'foodwaste', 'admissiondata', 'employee'];
$table = $_GET['table'] ?? '';

if (!in_array($table, $allowed_tables)) {
    echo json_encode(["success" => false, "message" => "Invalid table"]);
    exit;
}

$result = $conn->query("SELECT * FROM $table ORDER BY submitted_at DESC");
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(["success" => true, "data" => $data]);
