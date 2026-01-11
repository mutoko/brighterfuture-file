<?php
session_start(); // Start the session to access session variables
ini_set('display_errors', 1);
error_reporting(E_ALL);

// DB connection
$servername = "localhost";
$username = "brighte6_brighterfuture";
$password = "Eb3/37837/18";
$dbname = "brighte6_brighterfuture";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle multiple resume uploads
$resumePaths = [];
if (isset($_FILES['resume']) && $_FILES['resume']['error'][0] === UPLOAD_ERR_OK) {
    $uploadDir = "uploads/resumes/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    foreach ($_FILES['resume']['tmp_name'] as $index => $tmpName) {
        $originalName = basename($_FILES['resume']['name'][$index]);
        $safeName = preg_replace("/[^a-zA-Z0-9\.\-_]/", "", $originalName);
        $uniqueName = time() . "_" . $safeName;
        $targetFile = $uploadDir . $uniqueName;

        if (move_uploaded_file($tmpName, $targetFile)) {
            $resumePaths[] = $targetFile;
        } else {
            die("Resume upload failed.");
        }
    }
}

// Get form values
$Email            = $_SESSION['username'] ?? ''; 
$jobCategory      = $_POST['jobCategory'] ?? '';
$jobTitle         = $_POST['jobTitle'] ?? '';
$salaryRange      = $_POST['salaryRange'] ?? '';
$salaryRange1     = $_POST['salaryRange1'] ??'';
$salaryRange2     = $_POST['salaryRange2'] ??'';
$salaryRange3     = $_POST['salaryRange3'] ??'';
$availability     = $_POST['availability'] ?? '';
$jobType          = $_POST['jobType'] ?? '';
$qualifications   = $_POST['qualifications'] ?? '';
$bestChoice       = $_POST['bestChoice'] ?? '';
$motivation       = $_POST['motivation'] ?? '';
$agreedToTerms    = isset($_POST['termsAgreement']) ? 1 : 0;
$agreedToPrivacy  = isset($_POST['privacyAgreement']) ? 1 : 0;
$submittedAt      = date("Y-m-d H:i:s");

// Combine all resume file paths into a single string
$resumePath = implode(',', $resumePaths);

// Insert into DB
$sql = "INSERT INTO job_applications (
    Email, jobCategory, jobTitle, salary_range, salary_range1, salary_range2, salary_range3 , availability, jobType,
    qualifications, best_choice, motivation, resume,
    agreed_to_terms, agreed_to_privacy, submitted_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "ssssssssssssssis",
    $Email, $jobCategory, $jobTitle, $salaryRange, $salaryRange1, $salaryRange2, $salaryRange3,
    $availability, $jobType, $qualifications, $bestChoice, $motivation, $resumePath,
    $agreedToTerms, $agreedToPrivacy, $submittedAt
);


if ($stmt->execute()) {
    echo "Job application submitted successfully.";
} else {
    echo "Database error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
