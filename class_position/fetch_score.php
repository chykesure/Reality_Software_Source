<?php
include "../db/dbcon.php";
$additionalInfo1 = $_GET['additionalInfo1'];
$additionalInfo2 = $_GET['additionalInfo2'];
$additionalInfo3 = $_GET['additionalInfo3'];
$query           = "SELECT * FROM first_record  WHERE  session='$additionalInfo1' OR class LIKE '%$additionalInfo2%'  AND term='$additionalInfo3'";
$query_run       = mysqli_query($con, $query);
$result_array    = [];
if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $row) {
        array_push($result_array, $row);
        }
    header('Content-type: application/json');
    echo json_encode($result_array);
    } else {
    //  // echo json_encode(['error' => 'No Record Found']);
    }