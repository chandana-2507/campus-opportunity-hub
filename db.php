<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "campus_opportunity_hub"
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully";

?>