<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "student_pg"
);

if(!$conn){
    die("Connection Failed!");
}

?>