<?php
header('Content-Type: application/json');


$host = 'localhost';
$user = 'brighte6_brighterfuture';
$password = 'Eb3/37837/18'; 
$dbname = 'brighte6_brighterfuture';

// Connect to the database
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Sanitize and validate inputs
$email = filter_input(INPUT_GET, 'email', FILTER_SANITIZE_EMAIL);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (empty($email) || empty($id)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing or invalid email or id']);
    exit;
}

// Prepare the SQL query using both email and id
$sql = "SELECT * FROM job_applications WHERE Email = ? AND id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'SQL prepare failed']);
    exit;
}

$stmt->bind_param("si", $email, $id);
$stmt->execute();
$result = $stmt->get_result();

// Return the result
if ($result && $result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    http_response_code(404);
    echo json_encode(['error' => 'No job application found with that email and id']);
}

$stmt->close();
$conn->close();
?>
