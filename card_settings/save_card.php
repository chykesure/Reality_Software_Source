<?php
include '../db/dbcon.php';
session_start();
if (isset($_POST['save'])) {
    $term = mysqli_real_escape_string($con, $_POST['term']);
    $ses  = mysqli_real_escape_string($con, $_POST['session']);
    $now  = mysqli_real_escape_string($con, $_POST['now']);
    $next = mysqli_real_escape_string($con, $_POST['next']);
    $no_schl = mysqli_real_escape_string($con, $_POST['no_schl']);
    $query2 = mysqli_query($con, "SELECT * FROM `resumption` WHERE  term ='$term' AND session='$ses'") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    if ($count > 0) {
        $_SESSION['message']      = 'Information Already Exist';
        $_SESSION['message_code'] = 'warning';
        header('Location:../card_settings/card_list.php');
        exit(0);
        } else {
        $sql    = "INSERT INTO `resumption`(next_term,term,session,open_term,no_school_open) VALUES ('$next','$term','$ses','$now','$no_schl')";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['message']      = 'Information Successfully Added';
            $_SESSION['message_code'] = 'success';
            header('Location:../card_settings/card_list.php');
            exit(0);

            } else {
            // echo 'failed: ' . mysqli_error($con);
            $_SESSION['message']      = 'Operation Failed';
            $_SESSION['message_code'] = 'error';
            header('Location:../card_settings/card_list.php');
            exit(0);
            }
        }

    }
?>