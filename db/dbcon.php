<?php
$con = mysqli_connect("localhost", "root", "", "sjca");

if (!$con) {
    echo "Database connected!" . mysqli_connect_error();
}
