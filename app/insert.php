<?php

include "db.php";


$name = "Juan Dela Cruz";
$email = "juan@gmail.com";


$sql = "INSERT INTO users(name,email)
VALUES('$name','$email')";


if ($conn->query($sql)) {

    echo "Data inserted successfully";

} else {

    echo "Error: " . $conn->error;

}

?>