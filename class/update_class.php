<?php
session_start();
include '../db/dbcon.php';
if (isset($_POST['update'])) {
    $id  = mysqli_real_escape_string($con, $_POST['sub_id']);
    $pre = mysqli_real_escape_string($con, $_POST['title']);

    // Convert to uppercase and remove whitespace
    $trimmedTitle = strtoupper(str_replace(' ', '', $pre));

    $query2 = mysqli_query($con, "SELECT * FROM class WHERE title ='$trimmedTitle' ") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);

    if ($count > 0) {
        $_SESSION['message']      = 'Class Already Exist';
        $_SESSION['message_code'] = 'error';
        header('Location:../class/class_list.php');
        exit(0);
        } else {
        $sql    = "UPDATE class  SET title= '$trimmedTitle' WHERE id = '$id' ";
        $result = mysqli_query($con, $sql);

        if ($result) {
            $_SESSION['message']      = 'Class Successfully Updated';
            $_SESSION['message_code'] = 'success';
            header('Location:../class/class_list.php');
            exit(0);
            } else {
            // echo"failed: ". mysqli_error($con);
            $_SESSION['message']      = 'Operation Failed';
            $_SESSION['message_code'] = 'error';
            header('Location:../class/class_list.php');
            exit(0);
            }
        }
    }
?>