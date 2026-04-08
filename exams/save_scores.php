<?php
session_start(); 

header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sjca";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database connection failed!"]);
    exit;
}

// Read input JSON
$data = json_decode(file_get_contents("php://input"), true);
if (!$data || !isset($data['students']) || !isset($data['term'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid data received!"]);
    exit;
}

// Validate class reference and subject
$classRef = $data['class_ref'] ?? "";
$subject = $data['subject'] ?? "";
$term = strtolower(trim($data['term'])); 
$username = $_SESSION['name'] ?? "Unknown"; // Ensure correct session key

// Map term to database table safely
$termTables = [
    "first term" => "first_term_temp",
    "second term" => "second_term_temp",
    "third term" => "third_term_temp"
];

if (!isset($termTables[$term])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid term provided!"]);
    exit;
}

$table = $termTables[$term];

// Prepare SQL statement for checking duplicates
$checkSql = "SELECT COUNT(*) FROM $table WHERE session = ? AND fullname = ? AND class = ? AND gender = ? AND term = ? AND subject = ?";
$checkStmt = $conn->prepare($checkSql);
if (!$checkStmt) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "SQL Prepare failed: " . $conn->error]);
    exit;
}

// Prepare SQL statement for insertion
$insertSql = "INSERT INTO $table (fullname, subject, first_ca, exam, total, gender, class, session, term, username) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$insertStmt = $conn->prepare($insertSql);
if (!$insertStmt) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "SQL Prepare failed: " . $conn->error]);
    exit;
}

$errors = [];
$successCount = 0;

// Process student records
foreach ($data['students'] as $student) {
    $fullname = $student['fullname'] ?? "";
    $subject = $student['subject'] ?? "";
    $first_ca = (int)($student['first_ca'] ?? 0);
    $exam = (int)($student['exam'] ?? 0);
    $total = (int)($student['total'] ?? 0);
    $gender = $student['gender'] ?? "";
    $class_name = $student['class_name'] ?? "";
    $session = $student['session'] ?? "";
    $term = $student['term'] ?? "";

    // Check for duplicates
    $checkStmt->bind_param("ssssss", $session, $fullname, $class_name, $gender, $term, $subject);
    $checkStmt->execute();
    $checkStmt->bind_result($count);
    $checkStmt->fetch();
    $checkStmt->store_result(); // Reset result set for next iteration

    if ($count > 0) {
        $errors[] = "Duplicate entry for $fullname in $subject.";
        continue; // Skip this entry
    }

    // Reset checkStmt before the next iteration
    $checkStmt->free_result();

    // Insert new record
    $insertStmt->bind_param("ssiiisssss", 
        $fullname, $subject, $first_ca, $exam, $total, 
        $gender, $class_name, $session, $term, $username
    );

    if (!$insertStmt->execute()) {
        $errors[] = "Insert failed for $fullname in $subject: " . $insertStmt->error;
    } else {
        $successCount++;
    }
}

// Cleanup
$checkStmt->close();
$insertStmt->close();
$conn->close();

$response = ["status" => "success", "message" => "$successCount records saved successfully!"];
if (!empty($errors)) {
    $response["errors"] = $errors;
}

echo json_encode($response);
exit;
?>
