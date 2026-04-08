<?php
require "../db/dbcon.php";
error_reporting(0);
if (isset($_POST['checking_add'])) {
    $fname        = $_POST['fname'];
    $gender       = $_POST['gender'];
    $class        = $_POST['clas'];
    $term         = $_POST['term'];
    $session      = $_POST['sess'];
    $class_ref        = $_POST['class_ref'];
    $t_remark     = $_POST['t_remark'];
    $teach_remark = $_POST['teach_remark'];
    $att          = $_POST['attendance'];
    $pre_remark   = $_POST['pre_remark'];
    $p_remark     = $_POST['p_remark'];
    $score        = $_POST['score'];
    $percentage   = $_POST['percentage'];
    $average      = $_POST['average'];
    $query = mysqli_query($con, "SELECT * from second_record WHERE fullname='$fname' and  session='$session' and Term='$term' and class ='$class'") or die(mysqli_error($con));
    $row = mysqli_fetch_assoc($query);
    error_reporting(0);
    $row = mysqli_fetch_assoc($query);
    if ($pre_remark == null) {
        $pre_remark = $p_remark;
        }
    if ($teach_remark == null) {
        $teach_remark = $t_remark;
        }
    ;
    $count = mysqli_num_rows($query);
    if ($count > 0) {
        $sqli     = " UPDATE `second_record` SET `fullname`='$fname',`gender`='$gender',`session`='$session',`term`='$term',`class_ref`='$class_ref',`p_comment`='$pre_remark',`t_comment`='$teach_remark',`attendance`='$att',`score`='$score',`average`='$average',`percentage`='$percentage' WHERE fullname ='$fname' and session='$session' and term='$term' and class ='$class'";
        $resulted = mysqli_query($con, $sqli);
        if ($resulted) {
            echo $return = "update";
            } else {
            echo $return = "error";
            }
        } else {
        $sql    = "INSERT INTO `second_record`(`fullname`,`gender`, `class`, `class_ref`, `session`, `term`, `p_comment`, `t_comment`,`attendance`,`score`,`average`,`percentage`) VALUES ('$fname','$gender','$class','$class_ref','$session','$term','$pre_remark','$teach_remark','$att','$score','$average','$percentage')";
        $result = mysqli_query($con, $sql);
        if ($result) {
            echo $return = "success";
            } else {
            echo $return = "error";
            }
        }
    }
?>