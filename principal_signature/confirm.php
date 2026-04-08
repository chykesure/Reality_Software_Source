<?php
include('../db/dbcon.php');
$delete_id = $_POST['del_id'];
$sql       = "DELETE FROM `principal_signature` WHERE id='$delete_id'";
$result    = mysqli_query($con, $sql);
if ($result) {
    echo "Information Successfully Deleted";
    } else {
    echo "Failed: " . mysqli_error($con);
    // echo"<script> alert(' Data deletion failed 😓 ');window.location='record.php';</script> ";
    }
?>