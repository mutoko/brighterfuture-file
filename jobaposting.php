<?php
session_start(); // Start session to access logged-in user
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost";
$username = "brighte6_brighterfuture";
$password = "Eb3/37837/18";
$dbname = "brighte6_brighterfuture";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data and email from session
$Email = $_SESSION['username'] ?? '';  //  email was saved during logins
$jobTitle         = $_POST['jobTitle'];
$jobCategory      = $_POST['jobCategory'];
$jobType          = $_POST['jobType'];
$vacancies        = $_POST['vacancies'];
$country          = $_POST['country'];
$city             = $_POST['city'];
$address          = $_POST['address'] ?? null;
$salaryType       = $_POST['salaryType'];
$benefits         = $_POST['benefits'] ?? null;
$jobDescription   = $_POST['jobDescription'];
$responsibilities = $_POST['responsibilities'];
$qualifications   = $_POST['qualifications'];
$experience       = $_POST['experience'] ?? null;
$deadline         = $_POST['deadline'];
$Instructions     = $_POST['Instructions'] ?? null;
$termsAgreement   = isset($_POST['termsAgreement']) ? 1 : 0;

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO job_posted (
    Email, jobTitle, jobCategory, jobType, vacancies, country, city, address, salaryType,
    benefits, jobDescription, responsibilities, 
    qualifications, experience, deadline, Instructions, termsAgreement
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssisssssssssssi",
    $Email, $jobTitle, $jobCategory, $jobType, $vacancies, $country, $city, $address, 
    $salaryType, $benefits, $jobDescription, 
    $responsibilities, $qualifications, $experience, $deadline, $Instructions, $termsAgreement
);

// Execute and check
if ($stmt->execute()) {
    echo "Job posted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
