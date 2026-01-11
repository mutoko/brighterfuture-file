<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB config
$config = [
    'host' => 'localhost',
    'username' => 'brighte6_brighterfuture',
    'password' => 'Eb3/37837/18',
    'database' => 'brighte6_brighterfuture'
];

try {
    // Create DB connection
    $conn = new mysqli(
        $config['host'],
        $config['username'],
        $config['password'],
        $config['database']
    );

    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }

    // Read raw POST data
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!isset($data['email']) || empty($data['email'])) {
        throw new Exception("Email or identifier is required.");
    }

    // Accept raw string without email validation
    $identifier = trim($data['email']);

    $stmt = $conn->prepare("SELECT * FROM employer_profile WHERE Email = ?");
    if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);

    $stmt->bind_param("s", $identifier);
    if (!$stmt->execute()) throw new Exception("Execute failed: " . $stmt->error);

    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $employee = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'data' => $employee,
            'message' => 'Employer data retrieved successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => "No employer found with that identifier"
        ]);
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
