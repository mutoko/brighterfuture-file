<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "brighte6_brighterfuture", "Eb3/37837/18", "brighte6_brighterfuture");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Handle file upload
$idUploadPath = "";
if (isset($_FILES['idUpload']) && $_FILES['idUpload']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $safeName = preg_replace("/[^a-zA-Z0-9\.\-_]/", "", basename($_FILES['idUpload']['name']));
    $uniqueName = time() . "_" . $safeName;
    $targetFile = $uploadDir . $uniqueName;

    if (move_uploaded_file($_FILES['idUpload']['tmp_name'], $targetFile)) {
        $idUploadPath = $targetFile;
    } else {
        echo json_encode(['success' => false, 'message' => 'File upload failed']);
        exit;
    }
}

// Collect form data
$fullName = trim($_POST['fullName'] ?? '');
$idNumber = trim($_POST['idNumber'] ?? '');
$email = trim($_POST['Email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['Address'] ?? '');
$status = trim($_POST['status'] ?? 'Unverified');
$createdAt = date("Y-m-d H:i:s");

// Check if email exists in user_logins
$checkStmt = $conn->prepare("SELECT username FROM user_logins WHERE username = ?");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$checkStmt->store_result();
if ($checkStmt->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Email not found in login records']);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// Build SQL UPDATE
$sql = "UPDATE employer_profile SET fullName=?, idNumber=?, phone=?, Address=?, status=?, created_at=?";
$params = [$fullName, $idNumber, $phone, $address, $status, $createdAt];
$types = "ssssss";

if (!empty($idUploadPath)) {
    $sql .= ", idUpload=?";
    $types .= "s";
    $params[] = $idUploadPath;
}

$sql .= " WHERE Email=?";
$types .= "s";
$params[] = $email;

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: '.$conn->error]);
    exit;
}

// Bind dynamically
$stmt->bind_param($types, ...$params);

// Execute
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => '✅ Employer profile updated successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => '❌ Update failed: '.$stmt->error]);
}

$stmt->close();
$conn->close();
