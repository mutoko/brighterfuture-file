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

$sql = "
   SELECT 
    ja.id,
    ja.jobCategory,
    ja.jobType,
    ja.email,
    ja.jobTitle,
    ep.phone_numbers
FROM job_applications ja
JOIN employee_profile ep ON ja.email = ep.Email
ORDER BY ja.id DESC;

";

$result = $conn->query($sql);

$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
$conn->close();
?>
