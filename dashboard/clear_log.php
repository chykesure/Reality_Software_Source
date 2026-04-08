<?php
session_start();
include('../db/dbcon.php');
if (isset($_POST['checking_del'])) {
    $id     = $_POST['id'];
    $sql    = "DELETE   FROM login_history ";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $_SESSION['mess']      = "Information Successfully Deleted";
        $_SESSION['mess_code'] = "success";
        exit(0);

        } else {
        $_SESSION['mess']      = "Operation Failed";
        $_SESSION['mess_code'] = "error";
        exit(0);
        }
    }
?>