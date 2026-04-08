<?php
// Assuming "dbcon.php" contains the database connection code
include("../db/dbcon.php");
session_start();

if (isset($_POST['save'])) {
    $fullname    = mysqli_real_escape_string($con, $_POST['fullname']);
    $fullname       = mysqli_real_escape_string($con, $_POST['fullname']);
    $fullname       = trim($fullname); // Trim leading and trailing spaces
    $fullname       = strtoupper($fullname);
    $prom        = mysqli_real_escape_string($con, $_POST['prom']);
    $discipline  = mysqli_real_escape_string($con, $_POST['discipline']);
    $sub_taken   = mysqli_real_escape_string($con, $_POST['sub_taken']);
    $class_taken = mysqli_real_escape_string($con, $_POST['class_taken']);
    $home        = mysqli_real_escape_string($con, $_POST['home']);
    $tel         = mysqli_real_escape_string($con, $_POST['tel']);
    $qual        = mysqli_real_escape_string($con, $_POST['qualification']);
    // Check if the teacher with the same fullname already exists
    $sql_check    = "SELECT * FROM teachers WHERE fullname = '$fullname' and class_taken = '$class_taken' and sub_taken = '$sub_taken'";
    $result_check = mysqli_query($con, $sql_check);
    if (mysqli_num_rows($result_check) > 0) {
        $_SESSION['message']      = "Duplicate Entry! Information Already Exists";
        $_SESSION['message_code'] = 'danger';
        header("Location:../teachers/teacher_list.php");
        exit(0);
        } else {
        $pic = $_FILES["image"]["name"];
        if ($pic == "" && $prom == "Master") {
            $pic = "default1.svg";
            }
            elseif($pic =="" && $prom=="Mr"){
            $pic = "default1.svg";
            } elseif ($pic == "" && $prom == "Miss") {
            $pic = "default2.svg";
            }
            elseif ($pic == "" && $prom == "Mrs") {
            $pic = "default2.svg";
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


        // If no duplicate entry found, proceed with inserting the data
        $sql    = "INSERT INTO teachers (`fullname`,`active`, `prom`, `discipline`, `sub_taken`, `class_taken`, `home_address`, `tel`, `qualification`, `image_url`)
            VALUES ('$fullname','Yes' , '$prom', '$discipline', '$sub_taken', '$class_taken', '$home', '$tel', '$qual', '$pic')";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $_SESSION['message']      = "Information Successfully Added";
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