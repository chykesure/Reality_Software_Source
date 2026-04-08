<?php
include "../db/dbcon.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Perform the delete operation in the database using $id


    $query = "DELETE FROM third_term_temp WHERE id = '$id'";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
              echo $return = "success";
            } else {
            echo $return = "error";
            }
}
