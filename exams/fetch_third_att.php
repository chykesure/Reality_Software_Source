<?php
require "../db/dbcon.php";
if (isset($_POST['checking'])) {
    $fname = $_POST['fname'];
    $class = $_POST['clas'];
    $term  = $_POST['term'];
    $sess  = $_POST['sess'];
    $query = mysqli_query($con, "select * from third_record where fullname='$fname' and session='$sess' and term='$term' and class ='$class'") or die(mysqli_error($con));
    $check_query = mysqli_num_rows($query);
    if ($check_query > 0) {
        $att = mysqli_fetch_array($query);
        echo $att['attendance'];
        }

    }