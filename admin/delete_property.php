<?php

include("../config.php");


$id=$_GET['id'];


$sql="DELETE FROM properties WHERE id='$id'";


mysqli_query($conn,$sql);


header("Location:view_properties.php");


?>