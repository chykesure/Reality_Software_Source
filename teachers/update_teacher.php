<?php
include("../db/dbcon.php");
session_start();

if (isset($_POST['update'])) {
    $id           = $_POST['id'];
    $fullname     = mysqli_real_escape_string($con, $_POST['fullname']);
    $fullname        = mysqli_real_escape_string($con, $_POST['fullname']);
    $fullname        = trim($fullname); // Trim leading and trailing spaces
    $fullname        = strtoupper($fullname);
    $prom         = mysqli_real_escape_string($con, $_POST['prom']);
    $pro          = mysqli_real_escape_string($con, $_POST['profile']);
    $home         = mysqli_real_escape_string($con, $_POST['home']);
    $disc         = mysqli_real_escape_string($con, $_POST['discipline']);
    $sub_taken1   = mysqli_real_escape_string($con, $_POST['sub_taken']);
    $sub_taken2   = mysqli_real_escape_string($con, $_POST['subject_taken']);
    $class_taken1 = mysqli_real_escape_string($con, $_POST['class_taken']);
    $class_taken2 = mysqli_real_escape_string($con, $_POST['clas_taken']);
    $tel          = mysqli_real_escape_string($con, $_POST['tel']);
    $qual         = mysqli_real_escape_string($con, $_POST['qualification']);
    $quali        = mysqli_real_escape_string($con, $_POST['quali']);
    $picture      = mysqli_real_escape_string($con, $_POST['picture']);
    $optradio     = mysqli_real_escape_string($con, $_POST['optradio']);


    $query2 = mysqli_query($con, "SELECT * FROM teachers WHERE fullname='$fullname' AND sub_taken = '$sub_taken1' AND class_taken='$class_taken1' AND id != '$id'") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);
    if ($count > 0) {
        $_SESSION['message']      = "Information Already Exists";
        $_SESSION['message_code'] = 'danger';
        header("Location:../teachers/teacher_list.php");
        exit(0);
        } else {

        if ($prom == null) {
            $prom = $pro;
            }
        if ($qual == null) {
            $qual = $quali;
            }
        if ($sub_taken1 == null) {
            $sub_taken1 = $sub_taken2;
            }
        if ($class_taken1 == null) {
            $class_taken1 = $class_taken2;
            }
        $pic = $_FILES["image"]["name"];
        if ($pic == "") {
            $pic = $picture;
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
                    move_uploaded_file($temp, "../teachers/uploads/" . $pic);
                    }
                }
            }



        $sql    = "UPDATE `teachers` SET `fullname`='$fullname',active ='$optradio',`prom`='$prom',`home_address`='$home',`tel`='$tel',`class_taken`='$class_taken1',`discipline`='$disc',`sub_taken`='$sub_taken1',`qualification`='$qual',`image_url`='$pic' WHERE id='$id'";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['message']      = "Information Updated Successfully";
            $_SESSION['message_code'] = 'success';
            header("Location:../teachers/teacher_list.php");
            exit(0);
            } else {
            $_SESSION['message']      = "Operation Failed";
            $_SESSION['message_code'] = 'danger';
            header("Location:../teachers/teacher_list.php");
            exit(0);
            }
        }
    }
?>