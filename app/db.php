<?php

$servername = "mysql";
$username = "IT302_CABALE";
$password = "IT302_CABALE";
$database = "IT302_CABALE";


$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database
);


if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);

}

echo "Database connected successfully";

?>