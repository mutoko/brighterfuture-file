<?php
header("Content-Type: application/json");
require_once 'db_connection.php'; // Update with your actual DB connection file

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $email = $_GET['email'] ?? '';
    $id = $_GET['id'] ?? '';

    if (empty($email) || empty($id)) {
        echo json_encode(["error" => "Missing email or id"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM job_posted WHERE Email = ? AND id = ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();

    if ($job) {
        echo json_encode([
            "jobTitle" => $job["jobTitle"] ?? "",
            "address" => $job["address"] ?? "",
            "jobType" => $job["jobType"] ?? "",
            "salaryType" => $job["salaryType"] ?? "",
            "country" => $job["country"] ?? "",
            "jobDescription" => $job["jobDescription"] ?? "",
            "jobCategory" => $job["jobCategory"] ?? "",
            "responsibilities" => $job["responsibilities"] ?? "",
            "qualifications" => $job["qualifications"] ?? "",
            "experience" => $job["experience"] ?? "",
            "benefits" => $job["benefits"] ?? "",
            "Instructions" => $job["Instructions"] ?? "",
            "deadline" => $job["deadline"] ?? "",
            "status" => $job["status"] ?? "",
            "applicantPhone" => $job["applicant_Phone"] ?? "",
            "applicantMessage" => $job["applicant_Message"] ?? "",
        ]);
    } else {
        echo json_encode(["error" => "Job not found"]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_GET['email'] ?? '';
    $id = $_GET['id'] ?? '';

    $data = json_decode(file_get_contents("php://input"), true);
    $applicant_Phone = $data['applicant_Phone'] ?? '';
    $applicant_Message = $data['applicant_Message'] ?? '';
    $status_display = $data['status_display'] ?? '';

    if (empty($email) || empty($id) || empty($applicant_Phone) || empty($applicant_Message) || empty($status_display)) {
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE job_posted SET applicant_Phone = ?, applicant_Message = ?, status = ? WHERE Email = ? AND id = ?");
    $stmt->bind_param("ssssi", $applicant_Phone, $applicant_Message, $status_display, $email, $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}


// If method not GET or POST
echo json_encode(["error" => "Unsupported request method"]);
exit;
?>
