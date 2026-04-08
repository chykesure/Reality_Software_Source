<?php
include "../db/dbcon.php";
session_start();
if (isset($_POST['search'])) {
    $response1 = "success";
    $response2 = "error";
    $q         = $con->real_escape_string($_POST['q']);
    $sql       = $con->query(query: "SELECT fullname FROM admission_portal WHERE TRIM(fullname) = '$q'");
    if ($sql->num_rows > 0) {
        echo $response2;
        } else {
        echo $response1;
        }
    }