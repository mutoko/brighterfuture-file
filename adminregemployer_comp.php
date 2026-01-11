<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "brighte6_brighterfuture", "Eb3/37837/18", "brighte6_brighterfuture");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Allowed statuses
$allowedStatus = ['Pending Verification','Verified','Unverified','Disqualified','Interviewed','Waiting Interview'];

// Get POST data
$status = $_POST['status'] ?? '';
$email = $_POST['identifier'] ?? '';

if (!$email) {
    echo json_encode(['success'=>false,'message'=>'Email identifier missing']);
    exit;
}

if (!in_array($status, $allowedStatus)) {
    echo json_encode(['success'=>false,'message'=>'Invalid status']);
    exit;
}

$fullName = $_POST['fullName'] ?? '';
$idNumber = $_POST['idNumber'] ?? '';
$industryType = $_POST['industryType'] ?? '';
$phone = $_POST['companyPhone'] ?? '';
$Address = $_POST['Address'] ?? '';
$contactPersonName = $_POST['contactPersonName'] ?? '';
$contactDesignation = $_POST['contactDesignation'] ?? '';
$contactPhone = $_POST['contactPhone'] ?? '';
$companyDescp = $_POST['companyDescription'] ?? '';

$companyProfilePath = "";
if (!empty($_FILES['company-profile']['name'])) {
    $dir = "uploads/";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $safeName = time() . "_" . preg_replace("/[^a-zA-Z0-9.\-_]/", "", $_FILES['company-profile']['name']);
    $path = $dir . $safeName;

    if (!move_uploaded_file($_FILES['company-profile']['tmp_name'], $path)) {
        echo json_encode(['success'=>false,'message'=>'File upload failed']);
        exit;
    }
    $companyProfilePath = $path;
}

// Prepare SQL
$sql = "UPDATE employer_profile SET fullName=?, idNumber=?, industryType=?, phone=?, Address=?, contactPersonName=?, contactDesignation=?, contactPhone=?, companyDescp=?, status=?";
if ($companyProfilePath) $sql .= ", companyprofile=?";
$sql .= " WHERE Email=?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success'=>false,'message'=>'Prepare failed: '.$conn->error]);
    exit;
}

// Bind parameters
if ($companyProfilePath) {
    $stmt->bind_param("ssssssssssss", $fullName, $idNumber, $industryType, $phone, $Address, $contactPersonName, $contactDesignation, $contactPhone, $companyDescp, $status, $companyProfilePath, $email);
} else {
    $stmt->bind_param("sssssssssss", $fullName, $idNumber, $industryType, $phone, $Address, $contactPersonName, $contactDesignation, $contactPhone, $companyDescp, $status, $email);
}

// Execute
if ($stmt->execute()) {
    echo json_encode(['success'=>true,'message'=>'Update successful']);
} else {
    echo json_encode(['success'=>false,'message'=>'Update failed: '.$stmt->error]);
}

$stmt->close();
$conn->close();
