<?php
session_start();
include('../db/dbcon.php');

if (isset($_POST['save'])) {
    $name  = mysqli_real_escape_string($con, $_POST['uname']);
    $pass  = mysqli_real_escape_string($con, $_POST['pass']);
    $role  = mysqli_real_escape_string($con, $_POST['role']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $query2 = mysqli_query($con, "SELECT * from login where Username='$name' OR email='$email' ") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    }
if ($count > 0) {
    $_SESSION['status']      = "User Information Already Exist";
    $_SESSION['status_code'] = "error";
    header("Location:../user/user.php");
    exit(0);
    } else {
    $pic = $_FILES["image"]["name"];
    if ($pic == "") {
        $pic = "default.svg";
        } else {
        $pic   = $_FILES["image"]["name"];
        $type  = $_FILES["image"]["type"];
        $size  = $_FILES["image"]["size"];
        $temp  = $_FILES["image"]["tmp_name"];
        $error = $_FILES["image"]["error"];

        if ($error > 0) {
            die("Error uploading file! Code $error.");
            } else {
            if ($size > 100000000000) //conditions for the file
                {
                die("Format is not allowed or file size is too big!");
                } else {
                move_uploaded_file($temp, "../user/uploads/" . $pic);
                }
            }
        }


    $sql = "INSERT INTO `login`( `Username`, `email`, `password`, `role`, `image_url`) VALUES ('$name','$email','$pass','$role','$pic')";

    $result = mysqli_query($con, $sql);
    if ($result) {
        $_SESSION['status']      = "User Successfully Added";
        $_SESSION['status_code'] = "success";
        header("Location:../user/user.php");
        exit(0);
        } else {
        // echo"failed: ". mysqli_error($con);
        $_SESSION['status']      = "Operation Failed";
        $_SESSION['status_code'] = "error";
        header("Location:../user/user.php");
        exit(0);
        }

    }


?>