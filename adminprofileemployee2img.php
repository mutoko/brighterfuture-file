<?php
session_start();
include 'db_connection.php';

// Default fallback image
$fallback = 'img/favicon.png';

// Check database connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Get email from URL parameter
$email = isset($_GET['email']) ? $_GET['email'] : '';

if (empty($email)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email parameter is missing']);
    exit;
}

// Get profile picture filename/path based on email
$sql = "SELECT profilepic FROM employee_profile WHERE Email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// If no user found, serve fallback image
if ($result->num_rows === 0) {
    readfile($fallback);
    exit;
}

$data = $result->fetch_assoc();
$profilepic = trim($data['profilepic'] ?? '');

// If no profile picture, use fallback image
if (!$profilepic) {
    readfile($fallback);
    exit;
}

// Detect if DB value includes folder
$path = (strpos($profilepic, 'uploads/') === 0) ? $profilepic : 'uploads/' . $profilepic;

// Check if the file exists
if (!file_exists($path)) {
    readfile($fallback);
    exit;
}

// Serve the image
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $path);
finfo_close($finfo);

header("Content-Type: $mimeType");
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
?>
