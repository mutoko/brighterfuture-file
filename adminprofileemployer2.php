<?php
header('Content-Type: application/json');



$host = 'localhost';
$user = 'brighte6_brighterfuture';
$password = 'Eb3/37837/18'; 
$dbname = 'brighte6_brighterfuture';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$email = isset($_GET['email']) ? $_GET['email'] : '';

if (empty($email)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email parameter is missing']);
    exit;
}

// Update this query to include all fields you need
$sql = "SELECT * FROM employer_profile WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
    echo json_encode($data);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Record not found']);
}

$conn->close();
?>