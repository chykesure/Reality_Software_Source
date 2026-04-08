<?php
session_start();
include('../db/dbcon.php');
if (isset($_POST['checking_del'])) {
    $id     = $_POST['id'];
    $sql    = "DELETE   FROM subject ";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $_SESSION['mes']      = "Information Successfully Deleted";
        $_SESSION['mes_code'] = "success";
        exit(0);

        } else {
        $_SESSION['mes']      = "Operation Failed";
        $_SESSION['mes_code'] = "error";
        exit(0);
        }
    }
?>