<?php
session_start();
include('../db/dbcon.php');
if (isset($_POST['checking_del'])) {
    $id     = $_POST['id'];
    $sql    = "DELETE   FROM session ";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $_SESSION['messas']      = "Information Successfully Deleted";
        $_SESSION['messas_code'] = "success";
        exit(0);

        } else {
        $_SESSION['messas']      = "Operation Failed";
        $_SESSION['messas_code'] = "error";
        exit(0);
        }
    }
?>