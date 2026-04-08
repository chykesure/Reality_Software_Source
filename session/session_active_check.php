<?php
session_start();
include('../db/dbcon.php');
if (isset($_POST['checking_active_add'])) {
    $active = $_POST['active'];
    $sql = mysqli_query($con, "SELECT * FROM session WHERE active='$active'") or die(mysqli_error($con));
    $result = mysqli_num_rows($sql);
    if ($result > 0) {
        echo "error";


        } else {
        echo "success";

        }
    }
if (isset($_POST['checking_active_edit'])) {
    $active = $_POST['active'];
    $sql = mysqli_query($con, "SELECT * FROM session WHERE active='$active'") or die(mysqli_error($con));
    $result = mysqli_num_rows($sql);
    if ($result > 0) {
        echo "error";


        } else {
        echo "success";

        }
    }
?>