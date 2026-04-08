<?php
session_start();
include('../db/dbcon.php');
$delete_id = $_POST['del_id'];
$sql       = "DELETE FROM resumption WHERE id='$delete_id'";

$result = mysqli_query($con, $sql);
if ($result) {
    echo "complete";
    $_SESSION['del_message']      = "Information Successfully Deleted";
    $_SESSION['del_message_code'] = "success";
    exit(0);

    } else {
    echo "error";
    $_SESSION['del_message']      = "Operation Failed";
    $_SESSION['del_message_code'] = "error";
    exit(0);
    }
?>