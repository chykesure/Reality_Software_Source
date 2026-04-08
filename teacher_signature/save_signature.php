<?php
session_start();
include('../db/dbcon.php');
if (isset($_POST['save'])) {
    $name     = mysqli_real_escape_string($con, $_POST['name']);
    $class     = mysqli_real_escape_string($con, $_POST['class']);
    $query2 = mysqli_query($con, "SELECT * from teacher_signature where owner='$name'AND class='$class' ") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    }
if ($count > 0) {
    $_SESSION['message'] = "Signature Already Exist";
    $_SESSION['message_code'] = 'error';
    header("Location:../teacher_signature/signature_list.php");
    exit(0);
    } else {
    $pic = $_FILES["image"]["name"];
    if ($pic == "") {
        $pic = "default.gif";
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
                move_uploaded_file($temp, "../teacher_signature/uploads/" . $pic);
                }
            }
        }


    $sql = "INSERT INTO `teacher_signature`(`owner`,`class`,`image_url`) VALUES ('$name','$class','$pic')";




    $result = mysqli_query($con, $sql);
    if ($result) {
        $_SESSION['message'] = "Signature Successfully Added";
        $_SESSION['message_code'] = 'success';
        header("Location:../teacher_signature/signature_list.php");
        exit(0);
        } else {
        // echo"failed: ". mysqli_error($con);
        $_SESSION['message'] = "Operation Failed";
        $_SESSION['message_code'] = 'error';
        header("Location:../teacher_signature/signature_list.php");
        exit(0);
       }

    }

?>
