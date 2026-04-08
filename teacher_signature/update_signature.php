<?php
session_start();
include '../db/dbcon.php';
if (isset($_POST['update'])) {
    $id     = mysqli_real_escape_string($con, $_POST['id']);
    $name   = mysqli_real_escape_string($con, $_POST['name']);
    $name1  = mysqli_real_escape_string($con, $_POST['name1']);
    $class  = mysqli_real_escape_string($con, $_POST['class']);
    $class1 = mysqli_real_escape_string($con, $_POST['class1']);
    $picture = mysqli_real_escape_string($con, $_POST['image1']);
    if($name==null){
        $name=$name1;
    }
    if($class==null){
        $class = $class1;
    }
    $pic = $_FILES["image"]["name"];
    if ($pic == "") {
        $pic = "$picture";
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
    $sql= "UPDATE  `teacher_signature` SET owner= '$name',class='$class',`image_url`='$pic'  WHERE id='$id'";
    $result = mysqli_query($con, $sql);
     if ($result) {
        $_SESSION['message']      = 'Information Updated Successfully';
        $_SESSION['message_code'] = 'success';
        header('Location:../teacher_signature/signature_list.php');
        exit(0);

        } else {
         $_SESSION['message']      = 'Operation Failed, if the this Error Continue Please the deveploper.';
        $_SESSION['message_code'] = 'success';
        header('Location:../teacher_signature/signature_list.php');
        exit(0);

        }

    
    }
?>