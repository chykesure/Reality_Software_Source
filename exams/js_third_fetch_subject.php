<?php
// Include database connection
include "../db/dbcon.php";
session_start();

// Check if the user is logged in
if (!isset($_SESSION['name'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

$nam = $_SESSION['name'];

// Retrieve and sanitize GET parameters
$fullname = filter_input(INPUT_GET, 'additionalInfo1', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$session = filter_input(INPUT_GET, 'additionalInfo3', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$term = filter_input(INPUT_GET, 'additionalInfo4', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$class = filter_input(INPUT_GET, 'additionalInfo5', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

// Validate required parameters
if (!$fullname || !$session || !$term || !$class) {
    echo json_encode(['error' => 'Missing required parameters']);
    exit();
}

// Fetch user role (username) from the database
$stmt = $con->prepare("SELECT Username FROM login WHERE email = ?");
$stmt->bind_param('s', $nam);
$stmt->execute();
$res = $stmt->get_result();
$userRow = $res->fetch_assoc();
$stmt->close();

if (!$userRow) {
    echo json_encode(['error' => 'Invalid user']);
    exit();
}

$validate_name = $userRow['Username'];

// Prepare the SQL query based on user role
if ($validate_name === 'admin') {
    $query = "SELECT * FROM third_term_temp WHERE fullname = ? AND session = ? AND Term = ? AND class = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('ssss', $fullname, $session, $term, $class);
} else {
    $query = "SELECT * FROM third_term_temp WHERE fullname = ? AND session = ? AND Term = ? AND class = ? AND username = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('sssss', $fullname, $session, $term, $class, $validate_name);
}

// Execute the query
$stmt->execute();
$result = $stmt->get_result();

$result_array = [];

while ($row = $result->fetch_assoc()) {
    $subject = $row['subject']; // Store subject for debugging

    // Fetch first-term total
    $first_term_query = "SELECT total FROM first_term_temp 
                         WHERE fullname = ? AND subject = ? AND session = ? AND class = ? AND term = 'First Term' 
                         LIMIT 1";
    $first_term_stmt = $con->prepare($first_term_query);
    if (!$first_term_stmt) {
        die(json_encode(['error' => 'First Term Query Failed: ' . $con->error]));
    }
    $first_term_stmt->bind_param("ssss", $fullname, $subject, $session, $class);
    $first_term_stmt->execute();
    $first_term_result = $first_term_stmt->get_result();
    $first_term_row = $first_term_result->fetch_assoc();
    $first_term_total = $first_term_row['total'] ?? 0; // Handle NULL values

    // Fetch second-term total
    $second_term_query = "SELECT total FROM second_term_temp 
                          WHERE fullname = ? AND subject = ? AND session = ? AND class = ? AND term = 'Second Term' 
                          LIMIT 1";
    $second_term_stmt = $con->prepare($second_term_query);
    if (!$second_term_stmt) {
        die(json_encode(['error' => 'Second Term Query Failed: ' . $con->error]));
    }
    $second_term_stmt->bind_param("ssss", $fullname, $subject, $session, $class);
    $second_term_stmt->execute();
    $second_term_result = $second_term_stmt->get_result();
    $second_term_row = $second_term_result->fetch_assoc();
    $second_term_total = $second_term_row['total'] ?? 0; // Handle NULL values

    // Rename values to match AJAX request
    $row['term_first'] = $first_term_total;
    $row['term_second'] = $second_term_total;

    $result_array[] = $row;
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode(!empty($result_array) ? $result_array : ['error' => 'No Record Found']);

// Close connections
$stmt->close();
$con->close();
?>
