<?php
include('../db/dbcon.php');
session_start();
if (isset($_POST['submit'])) {
    $id           = mysqli_real_escape_string($con, $_POST['id']);
    $fname        = mysqli_real_escape_string($con, $_POST['fname']);
    $fname        = trim($fname); // Trim leading and trailing spaces
    $fname        = strtoupper($fname);
    $old_name     = mysqli_real_escape_string($con, $_POST['old_name']);
    $age          = mysqli_real_escape_string($con, $_POST['age']);
    $dob          = mysqli_real_escape_string($con, $_POST['dob']);
    $gender1      = mysqli_real_escape_string($con, $_POST['gender1']);
    $gender2      = mysqli_real_escape_string($con, $_POST['gender2']);
    $state1       = mysqli_real_escape_string($con, $_POST['state']);
    $state2       = mysqli_real_escape_string($con, $_POST['state2']);
    $lga1         = mysqli_real_escape_string($con, $_POST['lga1']);
    $lga2         = mysqli_real_escape_string($con, $_POST['lga2']);
    $nation       = mysqli_real_escape_string($con, $_POST['nation']);
    $religion1    = mysqli_real_escape_string($con, $_POST['religion1']);
    $religion2    = mysqli_real_escape_string($con, $_POST['religion2']);
    $school_prev  = mysqli_real_escape_string($con, $_POST['school_prev']);
    $address_prev = mysqli_real_escape_string($con, $_POST['address_prev']);
    $prev_class1  = mysqli_real_escape_string($con, $_POST['prev_class1']);
    $prev_class2  = mysqli_real_escape_string($con, $_POST['prev_class2']);
    $add_class1   = mysqli_real_escape_string($con, $_POST['add_class1']);
    $add_class2   = mysqli_real_escape_string($con, $_POST['add_class2']);
    $parent_name  = mysqli_real_escape_string($con, $_POST['parent_name']);
    $address      = mysqli_real_escape_string($con, $_POST['address']);
    $tel          = mysqli_real_escape_string($con, $_POST['tel']);
    $occup1       = mysqli_real_escape_string($con, $_POST['occup1']);
    $occup2       = mysqli_real_escape_string($con, $_POST['occup2']);
    $occup3       = mysqli_real_escape_string($con, $_POST['occup3']);
    $sick_check1  = mysqli_real_escape_string($con, $_POST['sick_check1']);
    $sick_check2  = mysqli_real_escape_string($con, $_POST['sick_check2']);
    $method_sick  = mysqli_real_escape_string($con, $_POST['method_sick']);
    $attest_name  = mysqli_real_escape_string($con, $_POST['attest_name']);
    $attest_date  = mysqli_real_escape_string($con, $_POST['attest_date']);
    $picture2     = mysqli_real_escape_string($con, $_POST['picture2']);
    $prev_result2 = mysqli_real_escape_string($con, $_POST['prev_result2']);
    $signature2   = mysqli_real_escape_string($con, $_POST['signature2']);
    if ($gender1 == null) {
        $gender1 = $gender2;
        }
    if ($state1 == null) {
        $state1 = $state2;
        }
    if ($lga1 == null) {
        $lga1 = $lga2;
        }
    if ($religion1 == null) {
        $religion1 = $religion2;
        }
    if ($prev_class1 == null) {
        $prev_class1 = $prev_class2;
        }
    if ($add_class1 == null) {
        $add_class1 = $add_class2;
        }
    if ($occup1 == null) {
        $occup1 = $occup2;
        }
    if ($sick_check1 == null) {
        $sick_check1 = $sick_check2;
        }

    $pic1 = $_FILES["picture"]["name"];
    if ($pic1 == "") {
        $pic1 = $picture2;
        } else {
        $pic1  = $_FILES["picture"]["name"];
        $type  = $_FILES["picture"]["type"];
        $size  = $_FILES["picture"]["size"];
        $temp  = $_FILES["picture"]["tmp_name"];
        $error = $_FILES["picture"]["error"];
        if ($error > 0) {
            die("Error uploading file! Code $error.");
            } else {
            if ($size > 100000000000) //conditions for the file
                {
                die("Format is not allowed or file size is too big!");
                } else {
                move_uploaded_file($temp, "../admission_portal/uploads/" . $pic1);
                }
            }
        }



    $pic2 = $_FILES["prev_result"]["name"];
    if ($pic2 == "") {
        $pic2 = $prev_result2;
        } else {
        $pic2  = $_FILES["prev_result"]["name"];
        $type  = $_FILES["prev_result"]["type"];
        $size  = $_FILES["prev_result"]["size"];
        $temp  = $_FILES["prev_result"]["tmp_name"];
        $error = $_FILES["prev_result"]["error"];
        if ($error > 0) {
            die("Error uploading file! Code $error.");
            } else {
            if ($size > 100000000000) //conditions for the file
                {
                die("Format is not allowed or file size is too big!");
                } else {
                move_uploaded_file($temp, "../admission_portal/result_uploads/" . $pic2);
                }
            }
        }
    $pic3 = $_FILES["signature"]["name"];
    if ($pic3 == "") {
        $pic3 = $signature2;
        } else {
        $pic3  = $_FILES["signature"]["name"];
        $type  = $_FILES["signature"]["type"];
        $size  = $_FILES["signature"]["size"];
        $temp  = $_FILES["signature"]["tmp_name"];
        $error = $_FILES["signature"]["error"];
        if ($error > 0) {
            die("Error uploading file! Code $error.");
            } else {
            if ($size > 100000000000) //conditions for the file
                {
                die("Format is not allowed or file size is too big!");
                } else {
                move_uploaded_file($temp, "../admission_portal/parent_signature/" . $pic3);
                }
            }
        }

    $sql    = "UPDATE `admission_portal` SET `fullname`='$fname',`age`='$age', `date_of_birth`='$dob',`gender`='$gender1',`state_of_origin`='$state1',`lga`='$lga1',`nationality`='$nation',`religion`='$religion1',`name_of_school`='$school_prev',`school_address`='$address_prev',`present_class`='$prev_class1',`class_seeking`='$add_class1',`parent_name`='$parent_name',`home_address`='$address',`telephone`='$tel',`father_occupation`='$occup1',`mother_occupation`='$occup2',`guardian_occupation`='$occup3',`sickness`='$sick_check1',`method_sickness`='$method_sick',`attestation_name`='$attest_name',`date_attestation`='$attest_date',`picture`='$pic1',`prev_result`='$pic2',`signature`='$pic3' WHERE id='$id'";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $student = "UPDATE `students` SET  fullname='$fname' WHERE  TRIM(fullname)='$old_name'";
        mysqli_query($con, $student);
        $_SESSION['messages']      = 'Information Updated Successfully';
        $_SESSION['message_codes'] = 'success';
        header("Location:../admission_portal/student_info.php");
        exit(0);
        } else {
        // echo"failed: ". mysqli_error($con);
        $_SESSION['message']      = 'Operation Failed';
        $_SESSION['message_code'] = 'error';
        header("Location:../admission_portal/student_info.php");
        exit(0);
        }


    }

?>