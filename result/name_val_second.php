<?php
include "../db/dbcon.php";

// Check if the required parameters are set and not empty
if (isset($_GET['clas']) && isset($_GET['sess']) && isset($_GET['term'])) {
    $class   = $_GET['clas'];
    $session = $_GET['sess'];
    $term    = $_GET['term'];

    $query        = "SELECT * FROM second_record WHERE session='$session' AND term='$term' AND class LIKE '%$class%' ORDER BY fullname ASC";
    $query_run    = mysqli_query($con, $query);
    $result_array = [];

    if (mysqli_num_rows($query_run) > 0) {
        while ($row = mysqli_fetch_assoc($query_run)) {
            $result_array[] = $row;
            }

        header('Content-type: application/json');
        echo json_encode($result_array);
        } else {
        //  // echo json_encode(['error' => 'No Record Found']);
        }
    } else {
    // echo json_encode(['error' => 'Missing or empty parameters']);
    }
?>