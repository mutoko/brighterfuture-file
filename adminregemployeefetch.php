<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$config = [
    'host' => 'localhost',
    'username' => 'brighte6_brighterfuture',
    'password' => 'Eb3/37837/18',
    'database' => 'brighte6_brighterfuture'
];

try {
    // Create connection
    $conn = new mysqli(
        $config['host'],
        $config['username'],
        $config['password'],
        $config['database']
    );

    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }

    // Get the email from the POST body (JSON payload)
    $data = json_decode(file_get_contents('php://input'), true);

    $email = $data['email'] ?? null;

    if (empty($email)) {
        throw new Exception("Email parameter is required.");
    }

    // Sanitize the email (though we'll use prepared statements for security)
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    
    // if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //     throw new Exception("Invalid email format.");
    // }

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT * FROM employee_profile WHERE Email = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $employee = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'data' => $employee,
            'message' => 'Employee data retrieved successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => "No employee found with email: $email"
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
