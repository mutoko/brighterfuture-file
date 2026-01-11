<?php
session_start();
require_once 'db_connection.php';

header('Content-Type: application/json');

// Use the correct session key: 'username'
if (!isset($_SESSION['username']) || !isset($_SESSION['last_login'])) {
    echo json_encode(['error' => 'User not authenticated or session missing']);
    exit;
}

$email = $_SESSION['username'];  // this is actually the user's email
$last_login = $_SESSION['last_login'];

// Use correct table name: employee_profile
$sql = "SELECT full_name, status FROM employee_profile WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'full_name' => $row['full_name'],
        'status' => $row['status'],
        'last_login' => $last_login
    ]);
} else {
    echo json_encode(['error' => 'User not found in employee_profile']);
}

$stmt->close();
$conn->close();
?>
