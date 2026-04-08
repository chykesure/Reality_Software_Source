<?php
session_start();
include('../db/dbcon.php');

if (isset($_POST['save'])) {
    $sub      = mysqli_real_escape_string($con, $_POST['subject']);
    $sub      = trim($sub);
    $sub      = strtoupper($sub); // Convert to uppercase
    $optradio = mysqli_real_escape_string($con, $_POST['optradio']);
    $query2 = mysqli_query($con, "SELECT * from subject where TRIM(subject)='$sub' and TRIM(sect)='$optradio'") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    }
if ($count > 0) {
    $_SESSION['status']      = "Subject Already Exist";
    $_SESSION['status_code'] = "error";
    header("Location:../subject/subject_list.php");
    exit(0);
    } else {
    $sql    = "INSERT INTO subject(subject,sect) VALUES ('$sub','$optradio')";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $_SESSION['status']      = "Subject Successfully Added";
        $_SESSION['status_code'] = "success";
        header("Location:../subject/subject_list.php");
        exit(0);
        } else {
        // echo"failed: ". mysqli_error($con);
        $_SESSION['status']      = "Operation Failed";
        $_SESSION['status_code'] = "error";
        header("Location:../subject/subject_list.php");
        exit(0);

        }

    }

?>