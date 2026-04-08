<?php
include('../db/dbcon.php');
session_start();

if (isset($_POST['rank'])) {
    $rankid    = $_POST['rankid'];
    $full_name = $_POST['fullname'];
    $gender    = $_POST['gender'];
    $class     = $_POST['class'];
    $sub_class = $_POST['sub_class'];
    $session   = $_POST['session'];
    $term      = $_POST['term'];
    $total     = $_POST['total'];
    $rank      = $_POST['position'];
    if (empty($_POST['rankid'])) {
        $_SESSION['message']      = "RECORD NOT FOUND";
        $_SESSION['message_code'] = 'danger';
        header("Location:../class_position/validate_class_postion.php");
        } else {
        foreach ($full_name as $index => $fnamed) {
            $sdx_name      = $fnamed;
            $sdx_fullname  = $full_name[$index];
            $sdx_gender    = $gender[$index];
            $sdx_class     = $class[$index];
            $sdx_sub_class = $sub_class[$index];
            $sdx_session   = $session[$index];
            $sdx_term      = $term[$index];
            $sdx_total     = $total[$index];
            $sdx_rank      = $rank[$index];
            $query2 = mysqli_query($con, "SELECT * FROM class_position WHERE fullname='$sdx_fullname' AND sub_class='$sdx_sub_class' AND session='$sdx_session' AND term='$sdx_term'") or die(mysqli_error($con));
            $count = mysqli_num_rows($query2);
            if ($count > 0) {
                mysqli_query($con, "UPDATE class_position SET class='$sdx_class', ranks='$sdx_rank', total='$sdx_total' WHERE fullname='$sdx_fullname' AND session='$sdx_session' AND class='$sdx_class' AND sub_class='$sdx_sub_class'") or die(mysqli_error($con));
                $_SESSION['message']      = "Successfully Updated RANK!!";
                $_SESSION['message_code'] = 'success';
                header("Location:../class_position/validate_class_postion.php");
                exit(0);
                } else {
                $sql    = "INSERT INTO `class_position`(`fullname`,`class`,`sub_class`,`session`,`term`,`total`,`ranks`) VALUES ('$sdx_fullname','$sdx_class','$sdx_sub_class','$sdx_session','$sdx_term','$sdx_total','$sdx_rank')";
                $result = mysqli_query($con, $sql);
                }
            }
        if ($result) {
            $_SESSION['message']      = "Successfully added new RANK!!";
            $_SESSION['message_code'] = 'success';
            header("Location:../class_position/validate_class_postion.php");
            exit(0);
            }
        }
    }
?>