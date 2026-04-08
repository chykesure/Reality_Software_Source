<?php
include '../db/dbcon.php';
session_start();
if (isset($_POST['save'])) {
    $class = mysqli_real_escape_string($con, $_POST['class']);
    $class = trim($class); // Trim leading and trailing spaces
    $class = str_replace(' ', '', $class); // Remove remaining spaces
    $class = strtoupper($class); // Convert to uppercase

    $query2 = mysqli_query($con, "SELECT * FROM class WHERE TRIM(title)='$class' ") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    if ($count > 0) {
        $_SESSION['message']      = 'Class Already Exist';
        $_SESSION['message_code'] = 'error';
        header('Location:../class/class_list.php');
        exit(0);
        } else {
        $sql    = "INSERT INTO class (title) VALUES ('$class')";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['message']      = 'Class Successfully Added';
            $_SESSION['message_code'] = 'success';
            header('Location:../class/class_list.php');
            exit(0);
            } else {
            // echo 'failed: ' . mysqli_error($con);
            $_SESSION['message']      = 'Operation Failed';
            $_SESSION['message_code'] = 'error';
            header('Location:../class/class_list.php');
            exit(0);
            }
        }
    }
?>