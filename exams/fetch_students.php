<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['name'])) {
    die("<p class='text-danger'>Unauthorized access. Please log in.</p>");
}

$loggedInUser = $_SESSION['name']; // Logged-in user's username

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sjca";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<p class='text-danger'>Connection failed: " . $conn->connect_error . "</p>");
}

// Ensure required parameters are provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['class_ref'], $_POST['subject'], $_POST['term'])) {
    $classRef = trim($_POST['class_ref']);
    $subject = trim($_POST['subject']);
    $term = trim($_POST['term']);
} else {
    die("<p class='text-danger'>Class, Subject, or Term not selected.</p>");
}

// Fetch active session
$activeSession = "No active session";
$sql = "SELECT * FROM session WHERE active = 'Yes' LIMIT 1";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $sessionData = $result->fetch_assoc();
    $activeSession = $sessionData['session_one'] . ' / ' . $sessionData['session_two'];
}

// Fetch students for the selected class
$stmt = $conn->prepare("SELECT * FROM students WHERE class_ref = ?");
$stmt->bind_param("s", $classRef);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo '<input type="hidden" id="class_ref" value="' . htmlspecialchars($classRef) . '">';
    echo '<input type="hidden" id="subject" value="' . htmlspecialchars($subject) . '">';
    echo '<input type="hidden" id="term" value="' . htmlspecialchars($term) . '">';

    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered" id="studentsTable">';
    echo '<thead class="bg-dark text-white">';
    echo '<tr>';
    echo '<th>#</th><th>Student Name</th><th>Subject</th><th>CA</th><th>Exam Score</th>';
    echo '<th>Total</th><th>Gender</th><th>Class</th><th>Session</th><th>Term</th><th>Action</th>';
    echo '</tr>';
    echo '</thead><tbody>';

    $counter = 1;
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td class="serial">' . $counter++ . '</td>';
        echo '<td>' . htmlspecialchars($row['fullname']) . '</td>';
        echo '<td><input type="text" class="form-control subject-input" value="' . htmlspecialchars($subject) . '" readonly></td>';
        echo '<td><input type="number" class="form-control ca-input" min="0" max="30"></td>';
        echo '<td><input type="number" class="form-control exam-input" min="0" max="70"></td>';
        echo '<td><input type="number" class="form-control total-input" min="0" readonly></td>';
        echo '<td>' . htmlspecialchars($row['gender']) . '</td>';
        echo '<td>' . htmlspecialchars($row['class']) . '</td>';
        echo '<td>' . htmlspecialchars($activeSession) . '</td>';
        echo '<td><input type="text" class="form-control term-input" value="' . htmlspecialchars($term) . '" readonly></td>';
        echo '<td><button class="btn btn-danger btn-sm remove-row">Remove</button></td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '<button id="saveScoresBtn" class="btn btn-success">Save All Scores</button>';
    echo '</div>';
} else {
    echo "<p class='text-center text-danger'>No students found in $classRef.</p>";
}

$stmt->close();
$conn->close();
?>

<!-- jQuery & JavaScript Logic -->
<script src="jquery.min.js"></script>
<script>
    $(document).ready(function() {
    // CA & Exam input validation and total calculation
    $(document).on("input", ".ca-input, .exam-input", function() {
        let row = $(this).closest("tr");
        let ca = parseInt(row.find(".ca-input").val()) || 0;
        let exam = parseInt(row.find(".exam-input").val()) || 0;
        let totalInput = row.find(".total-input");

        // Ensure CA and Exam scores do not exceed limits
        if (ca > 30) {
            alert("CA score cannot be more than 30!");
            row.find(".ca-input").val(0);
            ca = 0;
        }
        if (exam > 70) {
            alert("Exam score cannot be more than 70!");
            row.find(".exam-input").val(0);
            exam = 0;
        }

        // Set total to 0 if exam score is 0
        if (exam === 0) {
            totalInput.val(0);
        } else {
            totalInput.val(ca + exam);
        }
    });

    // Handle row removal and update serial numbers
    $(document).on("click", ".remove-row", function() {
        $(this).closest("tr").remove();
        updateSerialNumbers();
    });

    function updateSerialNumbers() {
        $("#studentsTable tbody tr").each(function(index) {
            $(this).find(".serial").text(index + 1);
        });
    }

    // Save scores via AJAX
    $("#saveScoresBtn").click(function() {
        let students = [];
        let isValid = true;

        $("#studentsTable tbody tr").each(function() {
            let row = $(this);
            let caScore = row.find(".ca-input").val().trim();
            let examScore = row.find(".exam-input").val().trim();

            // Check if CA or Exam score is empty
            if (caScore === "" || examScore === "") {
                alert("CA and Exam scores cannot be empty!");
                row.find(".ca-input, .exam-input").css("border", "2px solid red");
                isValid = false;
                return false; // Exit the loop early
            } else {
                row.find(".ca-input, .exam-input").css("border", ""); // Reset border
            }

            let studentData = {
                fullname: row.find("td:eq(1)").text(),
                subject: row.find(".subject-input").val(),
                first_ca: caScore,
                exam: examScore,
                total: row.find(".total-input").val() || 0,
                gender: row.find("td:eq(6)").text(),
                class_name: row.find("td:eq(7)").text(),
                session: row.find("td:eq(8)").text(),
                term: row.find(".term-input").val()
            };
            students.push(studentData);
        });

        if (!isValid) return; // Stop execution if validation fails

        let dataToSend = {
            class_ref: $("#class_ref").val(),
            subject: $("#subject").val(),
            term: $("#term").val(),
            students: students
        };

        $.ajax({
            url: "save_scores.php",
            type: "POST",
            data: JSON.stringify(dataToSend),
            contentType: "application/json",
            success: function(response) {
                alert("Scores saved successfully!");
                console.log("Server Response:", response);
            },
            error: function(xhr, status, error) {
                alert("Error saving scores.");
                console.log("AJAX Error:", status, error, xhr.responseText);
            }
        });
    });
});

</script>