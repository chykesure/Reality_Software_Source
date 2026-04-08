<?php
// Include your database connection code here
$host = "localhost";
$username = "root";
$password = "";
$database = "sjca";

$connection = mysqli_connect($host, $username, $password, $database);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $studentId = $_GET['id'];

    // Fetch student data from the database
    $sql = "SELECT * FROM students WHERE id = " . $studentId;
    $result = mysqli_query($connection, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $studentData = mysqli_fetch_assoc($result);
        echo json_encode($studentData);
    } else {
        echo json_encode(['error' => 'Student not found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}

mysqli_close($connection);
