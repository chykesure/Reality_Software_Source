<?php
include('../db/dbcon.php');
session_start();
if (isset($_POST['submit'])) {
    $reg_no         = mysqli_real_escape_string($con, $_POST['reg_no']);
    $fname          = mysqli_real_escape_string($con, $_POST['fname']);
    $fname          = trim($fname); // Trim leading and trailing spaces
    $age            = mysqli_real_escape_string($con, $_POST['age']);
    $dob            = mysqli_real_escape_string($con, $_POST['dob']);
    $gender         = mysqli_real_escape_string($con, $_POST['gender']);
    $state          = mysqli_real_escape_string($con, $_POST['state']);
    $lga            = mysqli_real_escape_string($con, $_POST['lga']);
    $nation         = mysqli_real_escape_string($con, $_POST['nation']);
    $religion       = mysqli_real_escape_string($con, $_POST['religion']);
    $school_prev    = mysqli_real_escape_string($con, $_POST['school_prev']);
    $address_prev   = mysqli_real_escape_string($con, $_POST['address_prev']);
    $prev_class     = mysqli_real_escape_string($con, $_POST['prev_class']);
    $add_class      = mysqli_real_escape_string($con, $_POST['add_class']);
    $class_obtained = mysqli_real_escape_string($con, $_POST['class_obtained']);
    $department     = mysqli_real_escape_string($con, $_POST['department']);
    $parent_name    = mysqli_real_escape_string($con, $_POST['parent_name']);
    $address        = mysqli_real_escape_string($con, $_POST['address']);
    $tel            = mysqli_real_escape_string($con, $_POST['tel']);
    $occup1         = mysqli_real_escape_string($con, $_POST['pap']);
    $occup2         = mysqli_real_escape_string($con, $_POST['mom']);
    $occup3         = mysqli_real_escape_string($con, $_POST['guard']);
    $sick_check     = mysqli_real_escape_string($con, $_POST['sick_check']);
    $method_sick    = mysqli_real_escape_string($con, $_POST['method_sick']);
    $attest_name    = mysqli_real_escape_string($con, $_POST['attest_name']);
    $attest_date    = mysqli_real_escape_string($con, $_POST['attest_date']);
    $query = mysqli_query($con, "SELECT * FROM admission_portal WHERE fullname='$fname' AND date_of_birth='$dob' AND class_seeking='$add_class'") or die(mysqli_error($con));
    $counted = mysqli_num_rows($query);
    if ($counted > 0) {
        $_SESSION['message']      = "Information already Exist";
        $_SESSION['message_code'] = 'danger';
        header("Location:../admission_portal/student_info.php");
        exit(0);
        } else {
        if ($department == "None") {
            $department = "";
            }
        $query2 = mysqli_query($con, "SELECT * FROM students WHERE fullname='$fname' AND date_of_birth='$dob' AND class='$class_obtained'") or die(mysqli_error($con));
        $count = mysqli_num_rows($query2);
        if ($count > 0) {
            } else {
            $picture = $_FILES["picture"]["name"];
            if ($picture !== "") {
                $picture = $_FILES["picture"]["name"];
                $type    = $_FILES["picture"]["type"];
                $size    = $_FILES["picture"]["size"];
                $temp    = $_FILES["picture"]["tmp_name"];
                $error   = $_FILES["picture"]["error"];
                if ($error > 0) {
                    die("Error uploading file! Code $error.");
                    } else {
                    $pic1 = processAndCopyUploadedFile($_FILES["picture"], "../admission_portal/uploads/", "../students/uploads/");
                    }
                }
            $lucci = "INSERT INTO students(`reg_no`,`fullname`,`gender`, `date_of_birth`, `department`,`home_address`, `parent_no`,`class`,`state_of_origin`,`lga`,`image_url`) VALUES ('$reg_no','$fname','$gender','$dob','$department','$address','$tel','$class_obtained','$state','$lga','$picture')";
            mysqli_query($con, $lucci);
            }
        $pic = $_FILES["picture"]["name"];
        if ($pic == "") {
            $pic1 = "default.gif";
            } else {
            $pic1  = $_FILES["picture"]["name"];
            $type  = $_FILES["picture"]["type"];
            $size  = $_FILES["picture"]["size"];
            $temp  = $_FILES["picture"]["tmp_name"];
            $error = $_FILES["picture"]["error"];
            if ($error > 0) {
                die("Error uploading file! Code $error.");
                } else {
                if ($size > 100000000000000) //conditions for the file
                    {
                    die("Format is not allowed or file size is too big!");
                    } else {
                    move_uploaded_file($temp, "../admission_portal/uploads/" . $pic1);
                    move_uploaded_file($temp, "../students/uploads/" . $pic1);
                    }
                }
            }
        $pic2 = $_FILES["prev_result"]["name"];
        if ($pic2 == "") {
            $pic2 = "default.gif";
            } else {
            $pic2  = $_FILES["prev_result"]["name"];
            $type  = $_FILES["prev_result"]["type"];
            $size  = $_FILES["prev_result"]["size"];
            $temp  = $_FILES["prev_result"]["tmp_name"];
            $error = $_FILES["prev_result"]["error"];
            if ($error > 0) {
                die("Error uploading file! Code $error.");
                } else {
                if ($size > 100000000000000) //conditions for the file
                    {
                    die("Format is not allowed or file size is too big!");
                    } else {
                    move_uploaded_file($temp, "../admission_portal/result_uploads/" . $pic2);
                    }
                }
            }
        $pic3 = $_FILES["signature"]["name"];
        if ($pic3 == "") {
            $pic3 = "default.gif";
            } else {
            $pic3  = $_FILES["signature"]["name"];
            $type  = $_FILES["signature"]["type"];
            $size  = $_FILES["signature"]["size"];
            $temp  = $_FILES["signature"]["tmp_name"];
            $error = $_FILES["signature"]["error"];
            if ($error > 0) {
                die("Error uploading file! Code $error.");
                } else {
                if ($size > 100000000000000) //conditions for the file
                    {
                    die("Format is not allowed or file size is too big!");
                    } else {
                    move_uploaded_file($temp, "../admission_portal/parent_signature/" . $pic3);
                    }
                }
            }
        $sql = "INSERT INTO `admission_portal`(`fullname`, `age`, `date_of_birth`, `gender`, `state_of_origin`, `lga`, `nationality`, `religion`, `name_of_school`, `school_address`, `present_class`, `class_seeking`,`class_obtained`,`department`, `parent_name`, `home_address`, `telephone`, `father_occupation`, `mother_occupation`, `guardian_occupation`, `sickness`, `method_sickness`, `attestation_name`, `date_attestation`, `picture`, `prev_result`, `signature`) VALUES ('$fname','$age','$dob','$gender','$state','$lga','$nation','$religion','$school_prev','$address_prev','$prev_class','$add_class','$class_obtained','$department','$parent_name','$address','$tel','$occup1','$occup2','$occup3','$sick_check','$method_sick','$attest_name','$attest_date','$pic1','$pic2','$pic3')";


        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['message']      = "Student Successfully Added";
            $_SESSION['message_code'] = 'success';
            header("Location:../admission_portal/student_info.php");
            exit(0);
            } else {
            // echo"failed: ". mysqli_error($con);
            $_SESSION['message']      = "Operation Failed.";
            $_SESSION['message_code'] = 'danger';
            header("Location:../admission_portal/student_info.php");
            exit(0);
            }
        }



    }

function processAndCopyUploadedFile($fileInfo, $destinationPath1, $destinationPath2)
    {
    $fileName = $fileInfo["name"];
    $tempFile = $fileInfo["tmp_name"];

    $destinationFile1 = $destinationPath1 . basename($fileName);
    move_uploaded_file($tempFile, $destinationFile1); // Upload to the first destination

    $destinationFile2 = $destinationPath2 . basename($fileName);
    copy($destinationFile1, $destinationFile2); // Copy to the second destination

    return $fileName;
    }
?>