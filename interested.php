<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$property_id = $_GET['id'];

$sql = "INSERT INTO interested_properties(user_id, property_id)
VALUES('$user_id','$property_id')";

if(mysqli_query($conn,$sql))
{
    echo "<script>
    alert('Interest Submitted Successfully');
    window.location='my_interests.php';
    </script>";
}
else
{
    echo "Error";
}

?>