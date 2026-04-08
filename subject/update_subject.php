<?php
session_start();
include '../db/dbcon.php';
if (isset($_POST['update'])) {
    $id       = mysqli_real_escape_string($con, $_POST['sub_id']);
    $pre      = mysqli_real_escape_string($con, $_POST['subject']);
    $pre      = trim($pre);
    $pre      = strtoupper($pre);
    $optradio = mysqli_real_escape_string($con, $_POST['optradio']);
    $query2 = mysqli_query($con, "SELECT * FROM subject WHERE subject ='$pre' AND sect ='$optradio' ") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    $count = mysqli_num_rows($query2);
    if ($count > 0) {
        $_SESSION['status']      = 'Subject Already Exist';
        $_SESSION['status_code'] = 'error';
        header('Location:../subject/subject_list.php');
        exit(0);
        } else {
        $sql    = "UPDATE subject  SET subject= '$pre' , sect ='$optradio' WHERE id = '$id' ";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['status']      = 'Subject Successfully Updated';
            $_SESSION['status_code'] = 'success';
            header('Location:../subject/subject_list.php');
            exit(0);
            } else {
            // echo"failed: ". mysqli_error($con);
            $_SESSION['status']      = "Operation Failed";
            $_SESSION['status_code'] = "error";
            header("Location:../subject/subject_list.php");
            exit(0);
            }

        }
    }
?>