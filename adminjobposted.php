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
        jp.id,
        jp.jobCategory,
        jp.jobType,
        jp.address,
        jp.email,
        jp.deadline,
        jp.salaryType,
        jp.status,
        ep.phone
    FROM job_posted jp
    LEFT JOIN employer_profile ep ON jp.email = ep.email
    ORDER BY jp.id DESC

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
