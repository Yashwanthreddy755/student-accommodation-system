<?php

session_start();

include("config.php");


if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
exit();
}


$user=$_SESSION['user_name'];


$sql="SELECT properties.*
FROM interested_properties

JOIN properties

ON interested_properties.property_id=properties.id

WHERE user_id='".$_SESSION['user_id']."'";


$result=mysqli_query($conn,$sql);



?>


<!DOCTYPE html>

<html>


<head>


<title>
Student Dashboard
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<nav class="navbar navbar-dark bg-primary">


<div class="container">


<h4 class="text-white">

Student Dashboard

</h4>


<a href="index.php"
class="btn btn-light">

Home

</a>


</div>


</nav>



<div class="container mt-5">


<h2>

Welcome <?php echo $user; ?>

</h2>


<hr>


<h3>
My Interested Properties
</h3>



<div class="row">


<?php


while($row=mysqli_fetch_assoc($result))

{


?>


<div class="col-md-4">


<div class="card shadow mb-4">



<img src="uploads/<?php echo $row['image']; ?>"
class="card-img-top"
height="200">



<div class="card-body">


<h4>

<?php echo $row['name']; ?>

</h4>


<p>

📍 <?php echo $row['city']; ?>

</p>


<p>

₹<?php echo $row['price']; ?>

</p>


</div>


</div>


</div>



<?php

}

?>


</div>


</div>



</body>


</html>