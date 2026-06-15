<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "trimtrack"
);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>