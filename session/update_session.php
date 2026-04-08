<?php
session_start();
include '../db/dbcon.php';
if (isset($_POST['update'])) {
  $id      = mysqli_real_escape_string($con, $_POST['sub_id']);
  $ses_one = mysqli_real_escape_string($con, $_POST['session_one']);
  $ses_two = mysqli_real_escape_string($con, $_POST['session_two']);
  $active  = mysqli_real_escape_string($con, $_POST['active']);
  $act     = mysqli_real_escape_string($con, $_POST['active2']);

  if ($active == null) {
    $active = $act;
    }
  $sql    = "UPDATE `session` SET `session_one`='$ses_one',`session_two`='$ses_two',`active`='$active' WHERE id='$id'";
  $result = mysqli_query($con, $sql);
  if ($result) {
    $_SESSION['message']      = 'Session Successfully Updated';
    $_SESSION['message_code'] = 'success';
    header('Location:../session/session_list.php');
    exit(0);
    } else {
    // echo"failed: ". mysqli_error($con);
    $_SESSION['message']      = 'Operation Failed';
    $_SESSION['message_code'] = 'error';
    header('Location:../session/session_list.php');
    exit(0);

    }
  }
?>