<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// DB connection
$servername = "localhost";
$username = "brighte6_brighterfuture";
$password = "Eb3/37837/18";
$dbname = "brighte6_brighterfuture";
$conn = new mysqli("localhost", "brighte6_brighterfuture", "Eb3/37837/18", "brighte6_brighterfuture");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$fullName = trim($_POST['fullName'] ?? '');
$idNumber = trim($_POST['idNumber'] ?? '');
$phone = trim($_POST['phone'] ?? '');  // Phone should be properly retrieved
$address = trim($_POST['address'] ?? '');
$Gender = trim($_POST['Gender'] ?? '');
$dob = trim($_POST['dob'] ?? '');
$createdAt = date("Y-m-d H:i:s");

// Validate phone number
if (empty($phone)) {
    echo "❌ Phone number cannot be empty.";
    exit;
}

// Check for existing phone number as username
$checkStmt = $conn->prepare("SELECT username FROM user_logins WHERE username = ?");
$checkStmt->bind_param("s", $phone); // Use phone as username
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    echo "❌ Phone number already exists as a username.";
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

// Insert staff data
$stmt = $conn->prepare("INSERT INTO staff (fullName, idNumber, phone, address, Gender, dob, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $fullName, $idNumber, $phone, $address, $Gender, $dob, $createdAt);

if ($stmt->execute()) {
    // Insert into user logins (using phone as username)
    $plainPassword = '1234';
    $role = 'Admin';
    $loginStmt = $conn->prepare("INSERT INTO user_logins (username, password, role) VALUES (?, ?, ?)");
    $loginStmt->bind_param("sss", $phone, $plainPassword, $role); // Use phone as username

    if ($loginStmt->execute()) {
        echo "✅ Staff registered and login created successfully.";
    } else {
        echo "⚠️ Staff registered, but login creation failed: " . $loginStmt->error;
    }
    $loginStmt->close();
} else {
    echo "❌ Insert failed: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
