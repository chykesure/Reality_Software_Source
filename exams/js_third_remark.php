<?php
include "../db/dbcon.php";
$additionalInfo1 = $_GET['additionalInfo1'];
$additionalInfo2 = $_GET['additionalInfo2'];
$query           = "SELECT * FROM third_record WHERE fullname='$additionalInfo1' and Term ='$additionalInfo2'";
$query_run       = mysqli_query($con, $query);
$result_array    = [];
if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $row) {
        array_push($result_array, $row);

        }
    header('Content-type: application/json');
    echo json_encode($result_array);
    } else {
    // echo json_encode(['error' => 'No Record Found']);
    }