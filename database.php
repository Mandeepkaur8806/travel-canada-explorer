<?php

function db_connect() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "travelcanadaexplorer";

    $conn = mysqli_connect($host, $user, $pass, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    return $conn;
}
?>
