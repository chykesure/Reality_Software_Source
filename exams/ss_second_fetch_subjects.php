<?php
// Include database connection
include "../db/dbcon.php";
session_start();

// Check if the user is logged in and session is set
if (!isset($_SESSION['name'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

// Retrieve the username from the session
$nam = $_SESSION['name'];

// Retrieve and validate additional information from GET request
$additionalInfo1 = filter_input(INPUT_GET, 'additionalInfo1', FILTER_SANITIZE_STRING);
$additionalInfo2 = filter_input(INPUT_GET, 'additionalInfo2', FILTER_SANITIZE_STRING); // Unused, consider removing if not needed
$additionalInfo3 = filter_input(INPUT_GET, 'additionalInfo3', FILTER_SANITIZE_STRING);
$additionalInfo4 = filter_input(INPUT_GET, 'additionalInfo4', FILTER_SANITIZE_STRING);
$additionalInfo5 = filter_input(INPUT_GET, 'additionalInfo5', FILTER_SANITIZE_STRING);

// Check if required parameters are provided
if (!$additionalInfo1 || !$additionalInfo3 || !$additionalInfo4 || !$additionalInfo5) {
    echo json_encode(['error' => 'Missing required parameters']);
    exit();
}

// Fetch user data from the database
$stmt = $con->prepare("SELECT Username FROM login WHERE email = ?");
$stmt->bind_param('s', $nam);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if (!$row) {
    echo json_encode(['error' => 'Invalid user']);
    exit();
}

$validate_name = $row['Username'];

// Prepare the SQL query based on user role
if ($validate_name === 'admin') {
    $query = "SELECT * FROM second_term_temp WHERE fullname = ? AND session = ? AND Term = ? AND class = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('ssss', $additionalInfo1, $additionalInfo3, $additionalInfo4, $additionalInfo5);
} else {
    $query = "SELECT * FROM second_term_temp WHERE fullname = ? AND session = ? AND Term = ? AND class = ? AND username = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('sssss', $additionalInfo1, $additionalInfo3, $additionalInfo4, $additionalInfo5, $validate_name);
}

// Execute the query
$stmt->execute();
$query_run = $stmt->get_result();

$result_array = [];

if ($query_run->num_rows > 0) {
    while ($row = $query_run->fetch_assoc()) {
        // Fetch first-term total
        $first_term_query = "SELECT total FROM first_term_temp 
                             WHERE fullname = ? AND subject = ? AND session = ? AND class = ? AND term = 'First Term' 
                             LIMIT 1";

        $first_term_stmt = $con->prepare($first_term_query);
        $first_term_stmt->bind_param("ssss", $additionalInfo1, $row['subject'], $additionalInfo3, $additionalInfo5);
        $first_term_stmt->execute();
        $first_term_result = $first_term_stmt->get_result();

        $first_term_total = 0;
        if ($first_term_row = $first_term_result->fetch_assoc()) {
            $first_term_total = $first_term_row['total'];
        }

        // Append first-term total to the current row
        $row['first_term_total'] = $first_term_total;
        $result_array[] = $row;
    }
    header('Content-type: application/json');
    echo json_encode($result_array);
} else {
    echo json_encode(['error' => 'No Record Found']);
}

// Close the statements and connection
$stmt->close();
$con->close();
?>
