<?php
session_start();
include 'db_connection.php';

// Default fallback image
$fallback = 'img/favicon.png';

if (!isset($_SESSION['username'])) {
    readfile($fallback);
    exit;
}

$email = $_SESSION['username'];

// Get profile picture filename/path
$sql = "SELECT profilepic FROM employee_profile WHERE Email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    readfile($fallback);
    exit;
}

$data = $result->fetch_assoc();
$profilepic = trim($data['profilepic'] ?? '');

if (!$profilepic) {
    readfile($fallback);
    exit;
}

// Detect if DB value includes folder
$path = (strpos($profilepic, 'uploads/') === 0) ? $profilepic : 'uploads/' . $profilepic;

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
