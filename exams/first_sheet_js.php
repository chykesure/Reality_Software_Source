<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'errors.log');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sjca";

// Enable MySQLi strict mode for better error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch unique classes
$classRefs = [];
$result = $conn->query("SELECT DISTINCT class_ref FROM students");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $classRefs[] = $row['class_ref'];
    }
}

// Fetch subjects
$subjects = [];
$result = $conn->query("SELECT * FROM subject");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
}

// Fetch active session
$activeSession = null;
$sql = "SELECT * FROM session WHERE active = 'Yes' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $activeSession = $result->fetch_assoc();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>REALITY HIGH SCHOOL</title>
    <link rel="icon" type="image/png" sizes="16x16" href="../images/pngwing.com.png">
    <link href="../css/style.css" rel="stylesheet">
    
    <script src="jquery.min.js"></script>
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

    <style>
        body {
            width: 100%;
            padding: 20px;
            margin: 0;
        }
        .container {
            width: 100%;
            max-width: 100%;
        }
        .table {
            width: 100%;
            table-layout: fixed;
        }
        .table input {
            width: 100%;
            padding: 5px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="text-center mb-0">Select Class, Subject & Session</h3>
            </div>
            <div class="card-body">
                <!-- Class selection -->
                <form id="classForm" class="mb-4">
                    <div class="mb-3">
                        <label for="class_ref" class="form-label">Select Class:</label>
                        <select id="class_ref" name="class_ref" class="form-control">
                            <option value="">-- Select Class --</option>
                            <?php foreach ($classRefs as $classRef): ?>
                                <option value="<?php echo htmlspecialchars($classRef); ?>">
                                    <?php echo htmlspecialchars($classRef); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Subject selection -->
                    <div class="mb-3">
                        <label for="subjectDropdown" class="form-label">Select Subject:</label>
                        <select id="subjectDropdown" name="subject" class="form-control">
                            <option value="">-- Select Subject --</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo htmlspecialchars($subject['subject']); ?>">
                                    <?php echo htmlspecialchars($subject['subject']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Term selection -->
                    <div class="mb-3">
                        <label for="termDropdown" class="form-label">Select Term:</label>
                        <select id="termDropdown" name="term" class="form-control">
                            <option value="">-- Select Term --</option>
                            <option value="First Term">First Term</option>
                            <option value="Second Term">Second Term</option>
                            <option value="Third Term">Third Term</option>
                        </select>
                    </div>

                    <!-- Active Session Display -->
                    <div class="mb-3">
                        <label for="sessionDisplay" class="form-label">Active Session:</label>
                        <input type="text" id="sessionDisplay" class="form-control" 
                               value="<?php echo $activeSession ? htmlspecialchars(($activeSession['session_one'] ?? '') . '/' . ($activeSession['session_two'] ?? '')) : 'No active session'; ?>" 
                               readonly>
                        <input type="hidden" id="sessionInput" name="session" 
                               value="<?php echo $activeSession ? htmlspecialchars(($activeSession['session_one'] ?? '') . '/' . ($activeSession['session_two'] ?? '')) : ''; ?>">
                    </div>
                </form>

                <!-- Table to display students -->
                <div id="studentsContainer" class="mt-4">
                    <!-- Student rows will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Fetch students when class, subject, or term is selected
            $('#class_ref, #subjectDropdown, #termDropdown').change(function() {
                const classRef = $('#class_ref').val();
                const subject = $('#subjectDropdown').val();
                const term = $('#termDropdown').val();
                const session = $('#sessionInput').val();

                if (classRef && subject && term) {
                    $.ajax({
                        url: 'fetch_students.php', // Ensure this file exists
                        type: 'POST',
                        data: {
                            class_ref: classRef,
                            subject: subject,
                            term: term,
                            session: session
                        },
                        beforeSend: function() {
                            $('#studentsContainer').html('<p>Loading students...</p>');
                        },
                        success: function(response) {
                            console.log("🔍 Server Response:", response); // Debugging
                            $('#studentsContainer').empty();

                            try {
                                let trimmedResponse = response.trim();
                                if (!trimmedResponse) {
                                    console.error("⚠ Empty response received!");
                                    alert("No students found or an error occurred.");
                                    return;
                                }
                                $('#studentsContainer').html(trimmedResponse);
                            } catch (e) {
                                console.error("⚠ Error processing response:", e);
                                alert("An unexpected error occurred.");
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error:", status, error);
                            alert('Error loading students. Please try again.');
                        }
                    });
                } else {
                    $('#studentsContainer').empty(); // Clear students table if fields are empty
                }
            });
        });
    </script>
</body>
</html>
