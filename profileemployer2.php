<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

include 'db_connection.php';

$phone = $_SESSION['username'];

$sql = "SELECT * FROM employer_profile WHERE phone = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $phone);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["error" => "Profile not found"]);
    exit;
}

$data = $result->fetch_assoc();

echo json_encode($data);
?>
