<?php
include "../db/dbcon.php";

if (isset($_POST['checking_add'])) {
    $sub   = mysqli_real_escape_string($con, $_POST['subject']);
    $total = mysqli_real_escape_string($con, $_POST['total']);
    $class = mysqli_real_escape_string($con, $_POST['clas']);
    $term  = mysqli_real_escape_string($con, $_POST['term']);
    $sess  = mysqli_real_escape_string($con, $_POST['session']);

    // Check if the record exists
    $query = mysqli_query($con, "SELECT * FROM class_average WHERE subject='$sub' AND sess='$sess' AND term='$term' AND class='$class'") or die(mysqli_error($con));
    $count = mysqli_num_rows($query);

    if ($count > 0) {
        // Record exists, update it
        $updateQuery = "UPDATE class_average SET total='$total' WHERE subject='$sub' AND sess='$sess' AND term='$term' AND class='$class'";
        mysqli_query($con, $updateQuery) or die(mysqli_error($con));
    } else {
        // Record does not exist, insert new one
        $insertQuery = "INSERT INTO class_average(subject, sess, term, total, class) VALUES ('$sub', '$sess', '$term', '$total', '$class')";
        $result = mysqli_query($con, $insertQuery) or die(mysqli_error($con));
        if ($result) {
            echo $return = "";
            } else {
            echo $return = "";
            }
    }
}
?>



