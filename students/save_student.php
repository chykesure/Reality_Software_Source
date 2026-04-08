<?php
session_start();
include('../db/dbcon.php');

if (isset($_POST['save'])) {
    $reg_no = mysqli_real_escape_string($con, $_POST['reg_no']);
    $fname = trim(mysqli_real_escape_string($con, $_POST['fname'])); // Trim leading and trailing spaces
    $fname = strtoupper($fname);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $dob = mysqli_real_escape_string($con, $_POST['dob']);
    $class = mysqli_real_escape_string($con, $_POST['class']);
    $class_ref = mysqli_real_escape_string($con, $_POST['class_ref']);
    $basic = mysqli_real_escape_string($con, $_POST['basic']);
    $home = mysqli_real_escape_string($con, $_POST['home']);
    $parent_no = mysqli_real_escape_string($con, $_POST['number']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $lga = mysqli_real_escape_string($con, $_POST['lga']);
    $depart = mysqli_real_escape_string($con, $_POST['department']);

    $query2 = mysqli_query($con, "SELECT * FROM students WHERE TRIM(fullname)='$fname' AND TRIM(date_of_birth)='$dob' AND TRIM(class)='$class'") or die(mysqli_error($con));
    $count = mysqli_num_rows($query2);

    if ($count > 0) {
        echo '<script>alert("Student Already Exist"); window.location = "../students/student_add.php" </script>';
        exit(0);
    } else {
        if ($depart == "None") {
            $depart = "";
        }

        $pic = "default1.svg"; // Default male picture
        if ($gender == "Female") {
            $pic = "default2.svg"; // Default female picture
        }

        if (!empty($_FILES["image"]["name"])) {
            $pic = mysqli_real_escape_string($con, $_FILES["image"]["name"]);
            $temp = $_FILES["image"]["tmp_name"];
            move_uploaded_file($temp, "../students/uploads/" . $pic);
        }

        $sql = "INSERT INTO students(`reg_no`, `fullname`, `gender`, `date_of_birth`, `department`, `home_address`, `parent_no`, `basic`, `class`, `class_ref`, `state_of_origin`, `lga`, `image_url`) 
                VALUES ('$reg_no', '$fname', '$gender', '$dob', '$depart', '$home', '$parent_no', '$basic', '$class', '$class_ref', '$state', '$lga', '$pic')";

        $result = mysqli_query($con, $sql);
        if ($result) {
            echo '<script>alert("Student Successfully Added"); window.location = "../students/student_add.php" </script>';
            //header("Location:../students/student_add.php");
            exit(0);
        } else {
            echo '<script>alert("Operation Failed."); window.location = "../students/student_add.php" </script>';
            exit(0);
        }
    }
}
?>
