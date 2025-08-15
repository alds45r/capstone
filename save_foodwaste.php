<?php
header('Content-Type: application/json');

// Connect to DB
$conn = new mysqli("localhost", "root", "", "redspartan");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit;
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['data']) || !is_array($data['data'])) {
    echo json_encode(["message" => "Invalid input"]);
    exit;
}

$batch_id = uniqid("batch_");
$submitted_by = $data['submitted_by'] ?? 'unknown@system.com';
$submitted_at = date("Y-m-d H:i:s");

foreach ($data['data'] as $row) {
    $campus = $conn->real_escape_string($row[0] ?? '');
    $year = intval($row[1] ?? 0);
    $date = $conn->real_escape_string($row[2] ?? ''); // Changed to full date
    $category = $conn->real_escape_string($row[3] ?? '');
    $quantity = floatval($row[4] ?? 0); // Corrected: use quantity instead of amount

    $sql = "INSERT INTO foodwaste 
        (campus, year, month, category, quantity, batch_id, submitted_by, submitted_at)
        VALUES 
        ('$campus', $year, '$date', '$category', $quantity, '$batch_id', '$submitted_by', '$submitted_at')";

    $conn->query($sql);
}

echo json_encode([
    "status" => "success",
    "message" => "foodwaste successfully saved",
    "batch_id" => $batch_id
]);
?>
