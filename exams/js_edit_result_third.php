<?php
require "../db/dbcon.php";
if (isset($_POST['checking_edit'])) {
    $fname       = $_POST['fname'];
    $id          = $_POST['id'];
    $gender      = $_POST['gen'];
    $term        = $_POST['term'];
    $class       = $_POST['clas'];
    $sess        = $_POST['sess'];
    $sub         = $_POST['sub'];
    $ca1         = $_POST['ca1'];
    /* $ca2         = $_POST['ca2']; */
    $exam        = $_POST['exam'];
    $term_first  = $_POST['term_first'];
    $term_second = $_POST['term_second'];
    $cumm        = $_POST['cumm'];
    $actual      = $_POST['actual'];
    $grade       = $_POST['grade'];
    $total       = $_POST['total'];
    $clas_grade  = $_POST['clas_grade'];
    if ($fname !== "") {
        $sql    = " UPDATE `third_term_temp` SET `fullname`='$fname',`gender`='$gender',`Term`='$term',`subject`='$sub',`first_ca`='$ca1',`exam`='$exam',`cumm`='$cumm',`actual`='$actual',`term_first`='$term_first',`term_second`='$term_second',`total`='$total',`grade`='$grade',`remark`='$clas_grade',`session`='$sess' WHERE  id ='$id'";
        $result = mysqli_query($con, $sql);
        if ($result) {
            echo "success";
            } else {
            echo "error";
            }

        }
    }
?>