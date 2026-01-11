<?php
session_start();
header('Content-Type: application/json');
include('db_connection.php');

// Decode JSON input
$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

// Input validation
if (!isset($data['username'], $data['password'])) {
    echo json_encode(['success' => false, 'message' => 'Missing username or password']);
    exit;
}

$username = $data['username'];
$password = $data['password'];

// Query to fetch user by username
$sql = "SELECT username, password,last_login, Role FROM user_logins WHERE username = ? LIMIT 1";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Compare plain-text passwords
        if ($password === $user['password']) {
            // Prevent session fixation
            session_regenerate_id(true);

            // Store username and role in session
            $_SESSION['username'] = $user['username'];
            $_SESSION['Role'] = $user['Role'];
            $_SESSION['last_login'] = $user['last_login'];


            // Update last_login timestamp
            $lastLogin = date('Y-m-d H:i:s');
            $updateStmt = $conn->prepare("UPDATE user_logins SET last_login = ? WHERE username = ?");
            $updateStmt->bind_param("ss", $lastLogin, $username);
            $updateStmt->execute();
            $updateStmt->close();

            // Return success with role
            echo json_encode([
                'success' => true,
                'Role' => $user['Role']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Query preparation failed']);
}

$conn->close();
?>
