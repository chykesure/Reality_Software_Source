<?php
include "../db/dbcon.php";
session_start();

if (isset($_POST['search'])) {
    $response1 = "<div class='error'><i class='fa fa-exclamation-circle'></i><span> Email not Verified </span></div>";
    $response2 = "<div class='success'><i class='fa fa-check-circle'></i><span> Email is Verified</span></div>";
    $q         = $con->real_escape_string($_POST['q']);
    $sql       = $con->query("SELECT email FROM login WHERE TRIM(email) = '$q'");
    if ($sql->num_rows > 0) {
        echo $response2;
        } else {
        echo $response1;
        }
    }

if (isset($_POST['searched'])) {
    $response1 = "<div class='error'><i class='fa fa-exclamation-circle'></i><span> Email not Verified </span></div>";
    $response2 = "<div class='success'><i class='fa fa-check-circle'></i><span> Email is Verified</span></div>";
    $q         = $con->real_escape_string($_POST['q']);
    $sql       = $con->query("SELECT email FROM login WHERE TRIM(email) = '$q'");
    if ($sql->num_rows > 0) {
        echo $response2;
        } else {
        echo $response1;
        }
    }

if (isset($_POST['checking_pass'])) {
    $response1 = "success";
    $response2 = "error";
    $pass      = $con->real_escape_string($_POST['pass']);
    $email     = $con->real_escape_string($_POST['email']);
    $sql       = $con->query("SELECT * FROM login WHERE TRIM(email)='$email' AND TRIM(password) = '$pass'");
    if ($sql->num_rows > 0) {
        echo $response1;
        } else {
        echo $response2;
        }
    }

if (isset($_POST['checking'])) {
    $email     = $con->real_escape_string($_POST['email']);
    $pass      = $con->real_escape_string($_POST['pass']);
    $role      = $con->real_escape_string($_POST['role']);
    $response1 = "success";
    $response2 = "Fail";
    $greet     = "start";
    $active    = "1";
    $sql       = $con->query("SELECT * FROM login WHERE TRIM(email) ='$email' AND TRIM(password) ='$pass' AND TRIM(role) ='$role'");
    $row       = mysqli_fetch_array($sql);
    $set       = $row['id'];
    $named     = $row['Username'];
    $url       = $row['image_url'];

    if ($row) {
        echo $response1;
        $_SESSION['name']   = $email;
        $_SESSION['userid'] = $row['id'];
        $_SESSION['greet']  = $greet;
        $login_time         = date('Y-m-d h:i:s');
        // Insert login history record
        $check     = "SELECT * FROM `login_history` WHERE user_name ='$named' and status='login'";
        $check_row = mysqli_fetch_array($sql);
        if ($check_row) {
            $update_check = "UPDATE `login_history` SET `status`='logout' WHERE user_name='$named'";
            mysqli_query($con, $update_check);
            }
        $insertLoginHistory = "INSERT INTO login_history (user_name,user_id,login_time,logout_time,status,image_url) VALUES ('$named','$set',NOW(),'00-00-0000 00:00:00', 'login','$url')";
        mysqli_query($con, $insertLoginHistory);
        } else {
        echo $response2;
        }
    }

if (isset($_POST['checking_admission'])) {
    $email     = $con->real_escape_string($_POST['email']);
    $pass      = $con->real_escape_string($_POST['pass']);
    $response1 = "success";
    $response2 = "Fail";
    $sql       = $con->query("SELECT * FROM login WHERE TRIM(email) ='$email' AND TRIM(password) ='$pass'");
    $row       = mysqli_fetch_array($sql);
    if ($row) {
        echo $response1;
        $_SESSION['name']   = $email;
        $_SESSION['userid'] = $row['id'];
        } else {
        echo $response2;
        }
    }
?>