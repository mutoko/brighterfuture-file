<?php
/* DEBUG (TURN OFF AFTER TESTING)
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

/* HELPER FUNCTIONS*/
function intOrNull($value) {
    return ($value === '' || $value === null) ? null : (int)$value;
}

function valOrNull($value) {
    return ($value === '' || $value === null) ? null : $value;
}

/* DATABASE CONNECTION*/
$conn = new mysqli(
    "localhost",
    "brighte6_brighterfuture",
    "Eb3/37837/18",
    "brighte6_brighterfuture"
);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => $conn->connect_error]);
    exit;
}

/* REQUEST CHECK*/
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$email = strtolower(trim($_POST['identifier'] ?? ''));

if (!$email) {
    echo json_encode(['success' => false, 'message' => 'Email missing']);
    exit;
}

/* FILE UPLOAD (COLLEGE CERT)*/
$uploadDir = 'uploads/';
$collegeCert = null;

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!empty($_FILES['college_certificates']) && $_FILES['college_certificates']['error'] === UPLOAD_ERR_OK) {
    $name = uniqid('cert_') . '_' . basename($_FILES['college_certificates']['name']);
    $path = $uploadDir . $name;

    if (!move_uploaded_file($_FILES['college_certificates']['tmp_name'], $path)) {
        echo json_encode(['success' => false, 'message' => 'File upload failed']);
        exit;
    }
    $collegeCert = $path;
} else {
    $stmt = $conn->prepare("SELECT college_certificates FROM employee_profile WHERE Email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($collegeCert);
    $stmt->fetch();
    $stmt->close();
}

/* CHECK EMPLOYEE EXISTS*/
$check = $conn->prepare("SELECT id FROM employee_profile WHERE Email=?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Employee not found']);
    exit;
}
$check->close();

/* UPDATE QUERY*/
$sql = "
UPDATE employee_profile SET
full_name=?, id_number=?, phone_numbers=?, dob=?, family_number=?, gender=?,
birth_village=?, birth_sublocation=?, birth_location=?, birth_division=?,
birth_county=?, birth_town=?, chief_contact=?, place_of_growing_up=?,
primary_school_1=?, primary_school_2=?, primary_completed=?,
SecondarySchool1=?, SecondarySchool2=?, SecondaryCompleted=?,
college_name=?, college_course=?, college_start_date=?, college_end_date=?,
college_grade=?, college_certificates=?, places_resided=?,
father_present=?, father_name=?, father_phone=?, father_id=?,
father_residence=?, father_home=?, mother_present=?, mother_name=?,
mother_phone=?, mother_id=?, mother_residence=?, mother_home=?,
employment_from=?, employment_to=?, employment_designation=?,
supervisor_name=?, supervisor_tel=?, company_name=?, company_tel=?,
company_location=?, referee_name=?, referee_tel=?, reason_leaving=?,
sibling_name=?, sibling_age=?, sibling_id=?, sibling_phone=?,
sibling_name2=?, sibling_age2=?, sibling_id2=?, sibling_phone2=?,
sibling_name3=?, sibling_age3=?, sibling_id3=?, sibling_phone3=?,
status=?, rating=?, review_comment=?, second_phone_number=?
WHERE Email=?
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => $conn->error]);
    exit;
}

/* DATA (STRICTLY MATCHES TABLE)*/
$data = [
    valOrNull($_POST['full_name'] ?? null),
    valOrNull($_POST['id_number'] ?? null),
    valOrNull($_POST['phone_numbers'] ?? null),
    valOrNull($_POST['dob'] ?? null),
    intOrNull($_POST['family_number'] ?? null),
    valOrNull($_POST['gender'] ?? null),

    valOrNull($_POST['birth_village'] ?? null),
    valOrNull($_POST['birth_sublocation'] ?? null),
    valOrNull($_POST['birth_location'] ?? null),
    valOrNull($_POST['birth_division'] ?? null),
    valOrNull($_POST['birth_county'] ?? null),
    valOrNull($_POST['birth_town'] ?? null),
    valOrNull($_POST['chief_contact'] ?? null),
    valOrNull($_POST['place_of_growing_up'] ?? null),

    valOrNull($_POST['primary_school_1'] ?? null),
    valOrNull($_POST['primary_school_2'] ?? null),
    valOrNull($_POST['primary_completed'] ?? null),

    valOrNull($_POST['SecondarySchool1'] ?? null),
    valOrNull($_POST['SecondarySchool2'] ?? null),
    valOrNull($_POST['SecondaryCompleted'] ?? null),

    valOrNull($_POST['college_name'] ?? null),
    valOrNull($_POST['college_course'] ?? null),
    valOrNull($_POST['college_start_date'] ?? null),
    valOrNull($_POST['college_end_date'] ?? null),
    valOrNull($_POST['college_grade'] ?? null),
    $collegeCert,
    valOrNull($_POST['places_resided'] ?? null),

    valOrNull($_POST['father_present'] ?? null),
    valOrNull($_POST['father_name'] ?? null),
    valOrNull($_POST['father_phone'] ?? null),
    valOrNull($_POST['father_id'] ?? null),
    valOrNull($_POST['father_residence'] ?? null),
    valOrNull($_POST['father_home'] ?? null),

    valOrNull($_POST['mother_present'] ?? null),
    valOrNull($_POST['mother_name'] ?? null),
    valOrNull($_POST['mother_phone'] ?? null),
    valOrNull($_POST['mother_id'] ?? null),
    valOrNull($_POST['mother_residence'] ?? null),
    valOrNull($_POST['mother_home'] ?? null),

    valOrNull($_POST['employment_from'] ?? null),
    valOrNull($_POST['employment_to'] ?? null),
    valOrNull($_POST['employment_designation'] ?? null),

    valOrNull($_POST['supervisor_name'] ?? null),
    valOrNull($_POST['supervisor_tel'] ?? null),
    valOrNull($_POST['company_name'] ?? null),
    valOrNull($_POST['company_tel'] ?? null),
    valOrNull($_POST['company_location'] ?? null),

    valOrNull($_POST['referee_name'] ?? null),
    valOrNull($_POST['referee_tel'] ?? null),
    valOrNull($_POST['reason_leaving'] ?? null),

    valOrNull($_POST['sibling_name'] ?? null),
    intOrNull($_POST['sibling_age'] ?? null),
    valOrNull($_POST['sibling_id'] ?? null),
    valOrNull($_POST['sibling_phone'] ?? null),

    valOrNull($_POST['sibling_name2'] ?? null),
    intOrNull($_POST['sibling_age2'] ?? null),
    valOrNull($_POST['sibling_id2'] ?? null),
    valOrNull($_POST['sibling_phone2'] ?? null),

    valOrNull($_POST['sibling_name3'] ?? null),
    intOrNull($_POST['sibling_age3'] ?? null),
    valOrNull($_POST['sibling_id3'] ?? null),
    valOrNull($_POST['sibling_phone3'] ?? null),

    valOrNull($_POST['status'] ?? 'Pending Verification'),
    intOrNull($_POST['rating'] ?? null),
    valOrNull($_POST['review_comment'] ?? null),
    valOrNull($_POST['second_phone_number'] ?? null),

    $email
];

/* BIND & EXECUTE*/
$stmt->bind_param(str_repeat('s', count($data)), ...array_map(
    fn($v) => $v === null ? null : (string)$v,
    $data
));

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Employee updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
