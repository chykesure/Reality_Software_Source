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
    $sub       = $_POST['subject'];
    $total     = $_POST['total'];
    $rank      = $_POST['rank'];
    if (empty($_POST['rankid'])) {
        echo "<script type='text/javascript'>alert('Records Not Found.');</script>";
        echo "<script>document.location='../subject_position/validate_subject_position.php'</script>";
        } else {
        foreach ($full_name as $index => $fnamed) {
            $sdx_name      = $fnamed;
            $sdx_fullname  = $full_name[$index];
            $sdx_gender    = $gender[$index];
            $sdx_class     = $class[$index];
            $sdx_sub_class = $sub_class[$index];
            $sdx_session   = $session[$index];
            $sdx_term      = $term[$index];
            $sdx_sub       = $sub[$index];
            $sdx_total     = $total[$index];
            $sdx_rank      = $rank[$index];
            $query2 = mysqli_query($con, "SELECT * FROM sub_position WHERE fullname='$sdx_fullname' AND sub_class='$sdx_sub_class' AND session='$sdx_session' AND term='$sdx_term' AND subject='$sdx_sub'") or die(mysqli_error($con));
            $count = mysqli_num_rows($query2);
            if ($count > 0) {
                mysqli_query($con, "UPDATE sub_position SET class='$sdx_class', gender='$sdx_gender', rank='$sdx_rank' , total='$sdx_total' WHERE fullname='$sdx_fullname' AND session='$sdx_session' AND subject='$sdx_sub'") or die(mysqli_error($con));
                $_SESSION['message']      = "Successfully Updated RANK!!";
                $_SESSION['message_code'] = 'success';
                header("Location:../subject_position/validate_subject_position.php");
                exit(0);
                } else {
                $sql    = "INSERT INTO `sub_position`(`fullname`,`gender`,`class`,`sub_class`,`subject`,`session`,`term`,`total`,`rank`) VALUES ('$sdx_fullname','$sdx_gender','$sdx_class','$sdx_sub_class','$sdx_sub','$sdx_session','$sdx_term','$sdx_total','$sdx_rank')";
                $result = mysqli_query($con, $sql);
                }
            }

        if ($result) {
            $_SESSION['message']      = "Successfully added new RANK!!";
            $_SESSION['message_code'] = 'success';
            header("Location:../subject_position/validate_subject_position.php");
            exit(0);
            }
        }
    }
?>