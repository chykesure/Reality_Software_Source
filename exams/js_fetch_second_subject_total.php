<?php
include '../db/dbcon.php';
if (isset($_POST['checking'])) {
   $fname = $_POST['fname'];
   $sub   = $_POST['sub'];
   $sess  = $_POST['sess'];
   $clas  = $_POST['clas'];
   $query2 = mysqli_query($con, "select * from second_term_temp where fullname = '$fname' and subject = '$sub' and session='$sess'  and class='$clas' ") or die(mysqli_error($con));
   $row = mysqli_fetch_assoc($query2);
   if ($row) {
      echo $row['total'];
      } else {
      echo "0";
      }
   }
?>