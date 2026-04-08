<?php
session_start();
include '../db/dbcon.php';



if (isset($_POST['update'])) {
    $id     = mysqli_real_escape_string($con, $_POST['sub_id']);
    $remark = mysqli_real_escape_string($con, $_POST['remark']);
    $remark = trim($remark); // Trim leading and trailing spaces
    $remark = strtoupper($remark); // Convert to uppercase
    $query2 = mysqli_query($con, "SELECT * FROM principal_remark WHERE remark ='$remark' ") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    $count = mysqli_num_rows($query2);
    if ($count > 0) {
        $_SESSION['message']      = 'Principal Remark Already Exist';
        $_SESSION['message_code'] = 'error';
        header('Location:../principal_remarks/principal_list.php');

        exit(0);
        } else {

        $sql    = "UPDATE principal_remark  SET remark= '$remark' WHERE id = '$id' ";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['message']      = 'Principal Remark Successfully Updated';
            $_SESSION['message_code'] = 'success';
            header('Location:../principal_remarks/principal_list.php');
            exit(0);
            } else {
            // echo"failed: ". mysqli_error($con);
            $_SESSION['status']       = "Operation Failed";
            $_SESSION['message_code'] = 'error';
            header('Location:../principal_remarks/principal_list.php');
            exit(0);
            }

        }
    }
?>