<?php
session_start();
include('../db/dbcon.php');
if (isset($_POST['checking_del'])) {
    $id     = $_POST['id'];
    $sql    = "DELETE   FROM class ";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $_SESSION['messa']      = "Information Successfully Deleted";
        $_SESSION['messa_code'] = "success";
        exit(0);

        } else {
        $_SESSION['messa']      = "Operation Failed";
        $_SESSION['messa_code'] = "error";
        exit(0);
        }
    }
?>