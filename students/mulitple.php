<?php
session_start();
require('../db/dbcon.php');
if (isset($_POST['checking_edit_multiple'])) {
    $ids   = $_POST['id'];
    $class = $_POST['clas'];
   
    if ($query_run) {
        $_SESSION['message']      = "Information Successfully Updated";
        $_SESSION['message_code'] = 'success';
        header("Location:../students/student_list.php");
        exit(0);
        } else {
        // echo"failed: ". mysqli_error($con);
        $_SESSION['message']      = "Operation Failed.";
        $_SESSION['message_code'] = 'error';
        header("Location:../students/student_list.php");
        exit(0);
        }

    }



if (isset($_POST['delete_multiple_data'])) {
    if (isset($_POST['ids'])) {
        foreach ($_POST['ids'] as $id) {
            $query     = "DELETE FROM students WHERE id='$id'";
            $query_run = mysqli_query($con, $query);
            }
        if ($query_run) {
            $_SESSION['message']      = "Information Successfully Deleted";
            $_SESSION['message_code'] = 'success';
            // header("Location:../students/student_list.php");
            exit(0);
            } else {
            // echo"failed: ". mysqli_error($con);
            $_SESSION['message']      = "Operation Failed.";
            $_SESSION['message_code'] = 'error';
            // header("Location:../students/student_list.php");
            exit(0);
            }

        }
    }


?>