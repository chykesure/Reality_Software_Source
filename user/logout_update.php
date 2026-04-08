<?php
include('../db/dbcon.php'); // Make sure you're including this correctly

// Assuming $_POST['id'] is coming from a form submission
$set          = mysqli_real_escape_string($con, $_POST['id']); // Sanitize the input
$log_out_time = date('Y-m-d h:i:s');
// Update logout history record
$updateLogoutHistory = "UPDATE login_history SET logout_time = NOW(), status = 'logout' WHERE user_id = '$set' AND status = 'login' ORDER BY login_time DESC LIMIT 1";
mysqli_query($con, $updateLogoutHistory);
// Update user's active status in the login table
$active = "0";
$update = "UPDATE login SET active='$active' WHERE id = '$set'";
mysqli_query($con, $update);
// Clear session data
session_unset();
session_destroy();
?>