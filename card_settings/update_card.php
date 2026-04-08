<?php
session_start();
include '../db/dbcon.php';



if (isset($_POST['update'])) {
    $id       = mysqli_real_escape_string($con, $_POST['id']);
    $term     = mysqli_real_escape_string($con, $_POST['term']);
    $term_old = mysqli_real_escape_string($con, $_POST['term_old']);
    $ses      = mysqli_real_escape_string($con, $_POST['session']);
    $ses_old  = mysqli_real_escape_string($con, $_POST['sess_old']);
    $ses      = mysqli_real_escape_string($con, $_POST['session']);
    $now      = mysqli_real_escape_string($con, $_POST['now']);
    $next     = mysqli_real_escape_string($con, $_POST['next']);
    $no_schl     = mysqli_real_escape_string($con, $_POST['no_schl']);

    if ($term == null) {
        $term = $term_old;
        }
    ;
    if ($ses == null) {
        $ses = $ses_old;
        }
    // $query2 = mysqli_query($con, "SELECT * FROM `resumption` WHERE  term ='$term' AND session='$ses'") or die(mysqli_error($con));
    // $count = mysqli_num_rows($query2);
    // if ($count > 0) {
    //     $_SESSION['message']      = 'Information Already Exist';
    //     $_SESSION['message_code'] = 'warning';
    //     header('Location:../card_settings/card_list.php');
    //     exit(0);
    //     }else {
        $sql    = "UPDATE `resumption` SET `next_term`='$next',`term`='$term',`session`='$ses',`open_term`='$now',`no_school_open`='$no_schl' WHERE id ='$id'";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['message']      = 'Information Successfully Updated';
            $_SESSION['message_code'] = 'success';
            header('Location:../card_settings/card_list.php');
            exit(0);
            } else {
            // echo"failed: ". mysqli_error($con);
            $_SESSION['message']      = 'Operation Failed';
            $_SESSION['message_code'] = 'error';
            header('Location:../card_settings/card_list.php');
            exit(0);
            }
        }

    // }

?>