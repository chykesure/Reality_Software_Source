<?php
require('../db/dbcon.php');
session_start();
    $id        = $_POST['id'];
    $reg_no    = mysqli_real_escape_string($con, $_POST['reg_no']);
    $fname     = mysqli_real_escape_string($con, $_POST['fname']);
    $fname     = trim($fname); // Trim leading and trailing spaces
    $fname     = strtoupper($fname);
    $old_name  = mysqli_real_escape_string($con, $_POST['old_name']);
    $gender    = mysqli_real_escape_string($con, $_POST['gender']);
    $gen       = mysqli_real_escape_string($con, $_POST['gen']);
    $dob       = mysqli_real_escape_string($con, $_POST['dob']);
    $class     = mysqli_real_escape_string($con, $_POST['class']);
    $clas      = mysqli_real_escape_string($con, $_POST['clas']);
    $class_ref  = mysqli_real_escape_string($con, $_POST['class_ref']);
    $basic      = mysqli_real_escape_string($con, $_POST['basic']);
    $home      = mysqli_real_escape_string($con, $_POST['home']);
    $parent_no = mysqli_real_escape_string($con, $_POST['number']);
    $state     = mysqli_real_escape_string($con, $_POST['state']);
    $origin    = mysqli_real_escape_string($con, $_POST['origin']);
    $lga       = mysqli_real_escape_string($con, $_POST['lga']);
    $local     = mysqli_real_escape_string($con, $_POST['local']);
    $depart    = mysqli_real_escape_string($con, $_POST['department']);
    $departed  = mysqli_real_escape_string($con, $_POST['depart']);
    $picture   = mysqli_real_escape_string($con, $_POST['picture']);

    
    
    if ($gender == null) {
        $gender = $gen;
        }
    if ($class == null) {
        $class = $clas;
        }
    if ($depart == null) {
        $depart = $departed;
        }
    if ($depart == "None") {
        $depart = "";
        }
    if ($state == null) {
        $state = $origin;
        }
    if ($lga == null) {
        $lga = $local;
        }
    $pic = $_FILES["image"]["name"];
    if ($pic == "") {
            if ($gender == "Female") {
                $pic = "default2.svg"; // Default female picture
            }
            if ($gender == "Male") {
                $pic = "default1.svg"; // Default male picture
            }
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
                move_uploaded_file($temp, "../students/uploads/" . $pic);
                }
            }
        }
    $sql    = "UPDATE  `students` SET reg_no='$reg_no',fullname='$fname',gender='$gender',date_of_birth='$dob',department='$depart',home_address='$home',parent_no='$parent_no', class='$class',class_ref='$class_ref',basic='$basic', state_of_origin='$state',lga='$lga',`image_url`='$pic'  WHERE id='$id'";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $admission = "UPDATE `admission_portal` SET  fullname='$fname' WHERE  TRIM(fullname)='$old_name'";
        mysqli_query($con, $admission);
        $sub_position = "UPDATE `sub_position` SET  fullname='$fname'  WHERE   TRIM(fullname)='$old_name'";
        mysqli_query($con, $sub_position);
        $first_record = "UPDATE `first_record` SET  fullname='$fname' WHERE   TRIM(fullname)='$old_name'";
        mysqli_query($con, $first_record);
        $second_record = "UPDATE `second_record` SET  fullname='$fname' WHERE   TRIM(fullname)='$old_name'";
        mysqli_query($con, $second_record);
        $third_record = "UPDATE `third_record` SET  fullname='$fname' WHERE   TRIM(fullname)='$old_name'";
        mysqli_query($con, $third_record);
        $class_position = "UPDATE `class_position` SET  fullname='$fname' WHERE   TRIM(fullname)='$old_name'";
        mysqli_query($con, $class_position);
        $first_temp = "UPDATE first_term_temp SET fullname= '$fname' WHERE TRIM(fullname)='$old_name'";
        mysqli_query($con, $first_temp);
        $second_temp = "UPDATE second_term_temp SET fullname= '$fname' WHERE TRIM(fullname)='$old_name'";
        mysqli_query($con, $second_temp);
        $third_temp = "UPDATE third_term_temp SET fullname= '$fname' WHERE TRIM(fullname)='$old_name'";
        mysqli_query($con, $third_temp);
        
        $_SESSION['message']      = 'Information Updated Successfully';
        $_SESSION['message_code'] = 'success';
        header('Location:../students/student_list.php');
        exit(0);

        } else {


        $_SESSION['message']      = 'Operation Failed';
        $_SESSION['message_code'] = 'error';
        header('Location:../students/student_list..php');
        }

    

?>