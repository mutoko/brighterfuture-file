<?php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "brighte6_brighterfuture";
$password = "Eb3/37837/18";
$dbname = "brighte6_brighterfuture";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]);
    exit;
}

// Handle file uploads
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// === Handle ID pictures (multiple) ===
$idPicPaths = [];
if (!empty($_FILES['idpicture']['name'][0])) {
    $idPath = $uploadDir . 'id_pics/';
    if (!file_exists($idPath)) mkdir($idPath, 0777, true);

    foreach ($_FILES['idpicture']['tmp_name'] as $key => $tmpName) {
        if ($_FILES['idpicture']['error'][$key] === UPLOAD_ERR_OK) {
            $fileName = basename($_FILES['idpicture']['name'][$key]);
            $safeName = preg_replace("/[^a-zA-Z0-9\.\-_]/", "", $fileName);
            $targetPath = $idPath . time() . '_' . $safeName;

            if (move_uploaded_file($tmpName, $targetPath)) {
                $idPicPaths[] = $targetPath;
            }
        }
    }
}
$idPicPath = implode(',', $idPicPaths);

// === Handle profile picture ===
$profilePicPath = '';
if (isset($_FILES['profilepic']) && $_FILES['profilepic']['error'] === UPLOAD_ERR_OK) {
    $picName = basename($_FILES['profilepic']['name']);
    $safeName = preg_replace("/[^a-zA-Z0-9\.\-_]/", "", $picName);
    $targetPath = $uploadDir . 'profilepics/';
    if (!file_exists($targetPath)) mkdir($targetPath, 0777, true);

    $finalPath = $targetPath . time() . '_' . $safeName;
    if (move_uploaded_file($_FILES['profilepic']['tmp_name'], $finalPath)) {
        $profilePicPath = $finalPath;
    }
}

// === Collect and validate phone number ===
$phoneNumbers = trim($_POST['phoneNumbers'] ?? '');
if (empty($phoneNumbers)) {
    echo json_encode(['success' => false, 'message' => 'Phone number is required']);
    exit;
}

// Validate phone number format (Kenyan format)
if (!preg_match('/^(0|\+?254)[17]\d{8}$/', $phoneNumbers)) {
    echo json_encode(['success' => false, 'message' => 'Invalid phone number format. Use Kenyan format (e.g., 0712345678 or +254712345678)']);
    exit;
}

$email = $phoneNumbers; // Create a simple email from phone

// === Check if phone already exists in user_logins ===
$checkStmt = $conn->prepare("SELECT username FROM user_logins WHERE username = ?");
$checkStmt->bind_param("s", $phoneNumbers);
$checkStmt->execute();
$checkStmt->store_result();
if ($checkStmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'This phone number is already registered. Please use a different number or login.']);
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// === Prepare employee data with only existing fields ===
$employeeData = [
    'fullName' => $_POST['fullName'] ?? '',
    'idNumber' => $_POST['idNumber'] ?? '',
    'phoneNumbers' => $phoneNumbers,
    'second_phone_number' => $_POST['second_phone_number'] ?? '',
    'dob' => $_POST['dob'] ?? '',
    'gender' => $_POST['gender'] ?? '',
    'years_experience' => $_POST['years_experience'] ?? '',
    'Email' => $email,
    'profilepic' => $profilePicPath,
    'idpicture' => $idPicPath
];

// === SQL insert with only existing fields ===
$sql = "INSERT INTO employee_profile (
    full_name, 
    id_number, 
    phone_numbers, 
    second_phone_number,
    dob, 
    gender, 
    years_experience,
    Email, 
    profilepic, 
    idpicture
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}

// Bind parameters
$stmt->bind_param(
    "ssssssisss",
    $employeeData['fullName'],
    $employeeData['idNumber'],
    $employeeData['phoneNumbers'],
    $employeeData['second_phone_number'],
    $employeeData['dob'],
    $employeeData['gender'],
    $employeeData['years_experience'],
    $employeeData['Email'],
    $employeeData['profilepic'],
    $employeeData['idpicture']
);

// === Execute ===
if ($stmt->execute()) {
    // Create login with plain password
    $plainPassword = '1234';
    $role = 'Employee';

    $loginStmt = $conn->prepare("INSERT INTO user_logins (username, password, role) VALUES (?, ?, ?)");
    if (!$loginStmt) {
        echo json_encode(['success' => false, 'message' => 'Login prepare failed: ' . $conn->error]);
        exit;
    }
    
    $loginStmt->bind_param("sss", $phoneNumbers, $plainPassword, $role);

    if ($loginStmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Account registered successfully! Your login phone is: ' . $phoneNumbers . ' and default password is: 1234']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Employee saved but login creation failed: ' . $loginStmt->error]);
    }
    $loginStmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Employee registration failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>