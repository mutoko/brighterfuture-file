<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("HTTP/1.1 401 Unauthorized");
    exit('Not logged in');
}

include 'db_connection.php';

$Email = $_SESSION['username'];

$sql = "SELECT profilepic FROM employee_profile WHERE Email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $Email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("HTTP/1.1 404 Not Found");
    exit('Profile not found');
}

$data = $result->fetch_assoc();
$profilepicPath = $data['profilepic'];

if (!$profilepicPath || !file_exists($profilepicPath)) {
    header("HTTP/1.1 404 Not Found");
    exit('Image not found');
}

// Get MIME type from file extension or using finfo
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $profilepicPath);
finfo_close($finfo);

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($profilepicPath));
readfile($profilepicPath);
exit;
?>
