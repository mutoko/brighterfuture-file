<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

include 'db_connection.php';

$phone_numbers = $_SESSION['username'];

$sql = "SELECT * FROM employee_profile WHERE phone_numbers = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $phone_numbers);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["error" => "Profile not found"]);
    exit;
}

$data = $result->fetch_assoc();

echo json_encode($data);
?>
