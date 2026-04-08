<?php
require('../db/dbcon.php');
session_start();

if (isset($_POST['update'])) {
    $id = $_POST['real_class'];
    $class = mysqli_real_escape_string($con, $_POST['class']);
    $class_ref = mysqli_real_escape_string($con, $_POST['class_ref']);
    $basic = mysqli_real_escape_string($con, $_POST['basic']);

    if($id == "GRADUATED"){
         // Proceed with the update if none of the above conditions are met
         $sql = "UPDATE `students` SET class='$class', class_ref='$class_ref', basic='$basic' WHERE class_ref='$id'";
         $result = mysqli_query($con, $sql);

         if ($result) {
             $_SESSION['message'] = 'Information Updated Successfully';
             $_SESSION['message_code'] = 'success';
         } else {
             $_SESSION['message'] = 'Operation Failed';
             $_SESSION['message_code'] = 'error';
         }
    }

    // Check if all conditions are met for an update
    if ($class == "GRADUATED" && $class_ref == "GRADUATED" && $basic == "GRADUATED") {
        // Proceed with the update
        $sql = "UPDATE `students` SET class='$class', class_ref='$class_ref', basic='$basic' WHERE class_ref='$id'";
        $result = mysqli_query($con, $sql);

        if ($result) {
            $_SESSION['message'] = 'Information Updated Successfully';
            $_SESSION['message_code'] = 'success';
        } else {
            $_SESSION['message'] = 'Operation Failed';
            $_SESSION['message_code'] = 'error';
        }
    } else {
        // Check if there are still students in the current class
        $checkSql = "SELECT * FROM students WHERE class_ref='$class_ref'";
        $resultCheck = mysqli_query($con, $checkSql);

        if (mysqli_num_rows($resultCheck) > 0) {
            // Students are still in the current class
            $_SESSION['message'] = 'There are still students in the current class. Update not allowed.';
            $_SESSION['message_code'] = 'error';
        } else {
            // Proceed with the update if none of the above conditions are met
            $sql = "UPDATE `students` SET class='$class', class_ref='$class_ref', basic='$basic' WHERE class_ref='$id'";
            $result = mysqli_query($con, $sql);

            if ($result) {
                $_SESSION['message'] = 'Information Updated Successfully';
                $_SESSION['message_code'] = 'success';
            } else {
                $_SESSION['message'] = 'Operation Failed';
                $_SESSION['message_code'] = 'error';
            }
        }
    }

    header('Location:../students/student_add.php');
    exit();
}

?>