<?php
include 'db_connection.php';

$response = [];

$response['job_posted'] = (int) $conn->query("SELECT COUNT(*) AS total FROM job_posted")->fetch_assoc()['total'];
$response['job_applications'] = (int) $conn->query("SELECT COUNT(*) AS total FROM job_applications")->fetch_assoc()['total'];
$response['employers'] = (int) $conn->query("SELECT COUNT(*) AS total FROM employer_profile")->fetch_assoc()['total'];
$response['employees'] = (int) $conn->query("SELECT COUNT(*) AS total FROM employee_profile")->fetch_assoc()['total'];

header('Content-Type: application/json');
echo json_encode($response);
?>
