<?php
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

// Handle ID upload
$idUploadPath = "";
if (isset($_FILES['idUpload']) && $_FILES['idUpload']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $originalName = basename($_FILES["idUpload"]["name"]);
    $safeName = preg_replace("/[^a-zA-Z0-9\.\-_]/", "", $originalName);
    $filename = time() . "_" . $safeName;
    $targetFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES["idUpload"]["tmp_name"], $targetFile)) {
        $idUploadPath = $targetFile;
    } else {
        die("ID upload failed.");
    }
}

// Get and sanitize form data
$fullName   = trim($_POST['fullName'] ?? '');
$idNumber   = trim($_POST['idNumber'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$address    = trim($_POST['address'] ?? '');
$createdAt  = date("Y-m-d H:i:s");

/* 🔥 EDIT: Email is set to phone */
$Email = $phone;

$status = 'Pending Verification';

// Validate phone number: accept 07xxxxxxxx OR +254xxxxxxxxx OR 254xxxxxxxxx
if (!preg_match('/^(?:0[1-9][0-9]{8}|(?:\+254|254)[1-9][0-9]{8})$/', $phone)) {
    die("Invalid phone number format. Use 07XXXXXXXX or +254XXXXXXXXX.");
}

// Check if phone number already exists in user_logins
$checkStmt = $conn->prepare("SELECT username FROM user_logins WHERE username = ?");
$checkStmt->bind_param("s", $phone);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo "❌ Phone number already exists in the login system.";
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// Insert into employer_profile
$sql = "INSERT INTO employer_profile (
    fullName, idNumber, idUpload, Email, phone, address, 
    contactPersonName, contactPhone, contactDesignation,
    companyprofile, companyDescp, industryType, created_at, status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "ssssssssssssss",
    $fullName, $idNumber, $idUploadPath,
    $Email, $phone, $address,
    $contactPersonName, $contactPhone, $contactDesignation,
    $companyprofile, $companyDescp, $industryType, $createdAt, $status
);

if ($stmt->execute()) {
    // Create user login using phone as username
    $plainPassword = '1234';
    $role = 'Employer';
    $loginStmt = $conn->prepare("INSERT INTO user_logins (username, password, role) VALUES (?, ?, ?)");
    $loginStmt->bind_param("sss", $phone, $plainPassword, $role);

    if ($loginStmt->execute()) {
        echo "✅ Account registered successfully. Use phone number: $phone and password: 1234 to log in.";
    } else {
        echo "⚠️ Individual registered, but login creation failed: " . $loginStmt->error;
    }

    $loginStmt->close();
} else {
    echo "❌ Database error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
