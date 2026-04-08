<?php
session_start();
require('../db/dbcon.php');
if (isset($_POST['checking_edit_multiple'])) {
    $id            = $_POST['id'];
    $class         = $_POST['clas']; // Change 'clas' to 'class'
    $success_count = 0;
    $error_count   = 0;
    foreach ($id as $index => $studentId) {
        $sdx_id    = $studentId;
        $sdx_class = $class; // Use the same class for all selected students

        $query     = "UPDATE students SET class = '$sdx_class' WHERE id = '$sdx_id'";
        $query_run = mysqli_query($con, $query);
        if ($query_run) {
            $success_count++;
            } else {
            $error_count++;
            }
        }
    if ($query_run) {
        echo "success";
        $_SESSION['multiple_edit']      = " $success_count Informations Successfully  Updated";
        $_SESSION['multiple_edit_code'] = "success";
        $success_count++;
        exit(0);
        } else {
        echo "error";
        $_SESSION['multiple_edit']      = "Operation Failed";
        $_SESSION['multiple_edit_code'] = "error";
        exit(0);
        }
    }
?>