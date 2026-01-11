<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

/* =========================
   DATABASE CONNECTION
========================= */
$servername = "localhost";
$username   = "brighte6_brighterfuture";
$password   = "Eb3/37837/18";
$dbname     = "brighte6_brighterfuture";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =========================
   FILE UPLOAD (Company Profile)
========================= */
$companyProfilePath = "";

if (isset($_FILES['company-profile']) && $_FILES['company-profile']['error'] === UPLOAD_ERR_OK) {

    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $originalName = basename($_FILES['company-profile']['name']);
    $safeName     = preg_replace("/[^a-zA-Z0-9.\-_]/", "", $originalName);
    $uniqueName   = time() . "_" . $safeName;
    $targetFile   = $uploadDir . $uniqueName;

    if (move_uploaded_file($_FILES['company-profile']['tmp_name'], $targetFile)) {
        $companyProfilePath = $targetFile;
    } else {
        die("❌ File upload failed.");
    }
}

/* =========================
   FETCH FORM DATA
========================= */
$fullName           = trim($_POST['fullName'] ?? '');
$idNumber           = trim($_POST['idNumber'] ?? '');
$industryType       = trim($_POST['industryType'] ?? '');
$phone              = trim($_POST['companyPhone'] ?? '');
$Address            = trim($_POST['Address'] ?? '');
$contactPersonName  = trim($_POST['contactPersonName'] ?? '');
$contactDesignation = trim($_POST['contactDesignation'] ?? '');
$contactPhone       = trim($_POST['contactPhone'] ?? '');
$companyDescp       = trim($_POST['companyDescription'] ?? '');
$createdAt          = date("Y-m-d H:i:s");

/* 🔥 Email is SAME as phone */
$Email = $phone;

/* =========================
   VALIDATIONS
========================= */
// Kenyan phone format (10 digits starting with 0)
if (!preg_match('/^0[1-9][0-9]{8}$/', $phone)) {
    die("❌ Invalid phone number. Must be 10 digits starting with 0.");
}

/* =========================
   CHECK IF PHONE EXISTS
========================= */
$checkStmt = $conn->prepare("SELECT username FROM user_logins WHERE username = ?");
$checkStmt->bind_param("s", $phone);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    die("❌ Error: Phone number already exists in login system.");
}
$checkStmt->close();

/* =========================
   INSERT INTO employer_profile
========================= */
$sql = "INSERT INTO employer_profile (
    fullName,
    idNumber,
    industryType,
    Email,
    phone,
    Address,
    contactPersonName,
    contactDesignation,
    contactPhone,
    companyprofile,
    companyDescp,
    created_at,
    status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending Verification')";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "ssssssssssss",
    $fullName,
    $idNumber,
    $industryType,
    $Email,
    $phone,
    $Address,
    $contactPersonName,
    $contactDesignation,
    $contactPhone,
    $companyProfilePath,
    $companyDescp,
    $createdAt
);

/* =========================
   EXECUTE & CREATE LOGIN
========================= */
if ($stmt->execute()) {

    /* Default login credentials */
    $plainPassword = "1234";   // ⚠️ Not secure (see note below)
    $role = "Employer";

    $loginStmt = $conn->prepare(
        "INSERT INTO user_logins (username, password, role) VALUES (?, ?, ?)"
    );
    $loginStmt->bind_param("sss", $phone, $plainPassword, $role);

    if ($loginStmt->execute()) {
      echo "✅ Account registered successfully. Use phone: $phone and default password: 1234 to log in.";
    } else {
        echo "⚠️ Employer saved, but login creation failed: " . $loginStmt->error;
    }

    $loginStmt->close();

} else {
    echo "❌ Database error: " . $stmt->error;
}

/* =========================
   CLOSE CONNECTION
========================= */
$stmt->close();
$conn->close();
?>
