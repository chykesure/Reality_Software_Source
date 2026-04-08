<?php
require "../db/dbcon.php";
if (isset($_POST['checking_add'])) {
    $fname       = $_POST['fname'];
    $class       = $_POST['clas'];
    $term        = $_POST['term'];
    $session     = $_POST['sess'];
    $gender      = $_POST['gender'];
    $sub         = $_POST['sub'];
    $first       = $_POST['first'];
    /* $second      = $_POST['sec']; */
    $exam        = $_POST['exam'];
    $cumm        = $_POST['cumm'];
    $actual      = $_POST['actual'];
    $term_first  = $_POST['term_first'];
    $term_second = $_POST['term_second'];
    $total       = $_POST['total'];
    $remark      = $_POST['gen_remark'];
    $grade       = $_POST['grade'];
    $username  = $_POST['username'];
    $query = mysqli_query($con, "SELECT * from third_term_temp WHERE subject='$sub' and fullname='$fname' and session='$session' and Term='$term'") or die(mysqli_error($con));
    $count = mysqli_num_rows($query);
    if ($count > 0) {
        echo $return = "fail";
        } else {
        $sql    = "INSERT INTO third_term_temp(fullname,Term,subject,first_ca,exam,actual,cumm,term_first,term_second,total,grade,remark,session,class,gender,username) VALUES ('$fname','$term','$sub','$first','$exam','$actual','$cumm','$term_first','$term_second','$total','$grade','$remark','$session','$class','$gender','$username')";
        $result = mysqli_query($con, $sql);
        if ($result) {
            echo $return = "success";
            } else {
            echo $return = "error";
            }
        }
    }
?>