<?php
include "../db/dbcon.php";
$value = $_GET['value'];

$query        = "SELECT * FROM subject WHERE sect = '$value'";
$query_run    = mysqli_query($con, $query);
$result_array = [];
if (mysqli_num_rows($query_run) > 0) {
    foreach ($query_run as $row) {
        array_push($result_array, $row);
        }
    header('Content-type: application/json');
    echo json_encode($result_array);
    } else {
    //  // echo json_encode(['error' => 'No Record Found']);
    }