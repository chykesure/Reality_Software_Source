<?php
session_start();
require('../db/dbcon.php');

if (isset($_POST['checking_del'])) {
    if (isset($_POST['id'])) {
        $success_count = 0;
        $error_count   = 0;

        foreach ($_POST['id'] as $id) {
            $query  = "DELETE FROM `students` WHERE id='$id'";
            $result = mysqli_query($con, $query);
            if ($result) {
                $success_count++;
                } else {
                $error_count++;
                }
            }

        if ($success_count > 0) {
            $_SESSION['del_message']      = " $success_count  Students Successfully deleted.";
            $_SESSION['del_message_code'] = "success";
            echo "success"; // Indicate success to the JavaScript code
            } else {
            $_SESSION['del_message']      = "Operation failed. No students were deleted.";
            $_SESSION['del_message_code'] = "error";
            echo "error"; // Indicate error to the JavaScript code
            }
        }
    }
?>