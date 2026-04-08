<?php
include '../db/dbcon.php';
session_start();
if (isset($_POST['save'])) {
    $ses_one = mysqli_real_escape_string($con, $_POST['session_one']);
    $ses_two = mysqli_real_escape_string($con, $_POST['session_two']);
    $active  = mysqli_real_escape_string($con, $_POST['active']);
    if ($active == null) {
        $active = 'No';
        }
    $query2 = mysqli_query($con, "SELECT * FROM session WHERE session_one ='$ses_one' AND session_two='$ses_two'") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    if ($count > 0) {
        $_SESSION['message']      = 'Session Already Exist';
        $_SESSION['message_code'] = 'warning';
        header('Location:../session/session_list.php');
        exit(0);
        } else {
        $sql    = "INSERT INTO session (session_one,session_two,active) VALUES ('$ses_one','$ses_two','$active')";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['message']      = 'Session Successfully Added';
            $_SESSION['message_code'] = 'success';
            header('Location:../session/session_list.php');
            exit(0);

            } else {
            // echo 'failed: ' . mysqli_error( $con );
            $_SESSION['message']      = 'Operation Failed';
            $_SESSION['message_code'] = 'error';
            header('Location:../session/session_list.php');
            }
        }

    }
?>