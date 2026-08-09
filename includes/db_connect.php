<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "Automation12!@",
    "bathabiles_food"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>