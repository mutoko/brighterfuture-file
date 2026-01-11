<?php
header('Content-Type: application/json');

require_once 'db_connection.php';

// Handle DB connection failure
if (!$conn || $conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

// Query applicants data with correct column names
$sql = "SELECT 
            ja.jobTitle AS job_title, 
            ja.motivation, 
            ja.qualifications, 
            ja.salary_range1,
            ja.salary_range2,
            ja.submitted_at, 
            ja.status,
            ja.Email,
            ep.profilepic,
            ep.primary_completed,
            ep.SecondaryCompleted,
            ep.college_course,
            ep.years_experience,
            ep.rating,
            ep.review_comment
        FROM job_applications ja
        LEFT JOIN employee_profile ep ON ja.Email = ep.Email
        WHERE ja.status = 'Available for Hire'
        ORDER BY ja.submitted_at DESC";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed: ' . $conn->error]);
    exit;
}

$applicants = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Format salary ranges with Ksh and thousand separators
        $formattedSalary1 = $row['salary_range1'] ? 'Ksh ' . number_format($row['salary_range1']) : '';
        $formattedSalary2 = $row['salary_range2'] ? 'Ksh ' . number_format($row['salary_range2']) : '';
        
        // Combine salary ranges if both exist
        if ($formattedSalary1 && $formattedSalary2) {
            $row['salary_range'] = $formattedSalary1 . ' - ' . $formattedSalary2;
        } else {
            $row['salary_range'] = $formattedSalary1 ?: $formattedSalary2;
        }
        
        // Remove email from the data that will be sent to frontend
        unset($row['Email']);
        
        $applicants[] = $row;
    }
}

echo json_encode($applicants);

$conn->close();
?>