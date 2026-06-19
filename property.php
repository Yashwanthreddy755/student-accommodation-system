<?php

session_start();

include("config.php");


if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}



$id=$_GET['id'];



$sql="SELECT * FROM properties WHERE id='$id'";


$result=mysqli_query($conn,$sql);


$row=mysqli_fetch_assoc($result);



?>


<!DOCTYPE html>

<html>


<head>


<title>
Property Details
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<style>


.property-img
{
height:400px;
object-fit:cover;
border-radius:15px;
}


.info-card
{
border-radius:15px;
}



</style>



</head>



<body>



<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand">

Student Accommodation

</a>


<a href="index.php"
class="btn btn-light">

Back

</a>


</div>

</nav>





<div class="container mt-5">


<div class="row">



<!-- Image -->


<div class="col-md-6">


<img src="uploads/<?php echo $row['image']; ?>"
class="img-fluid property-img shadow">


</div>





<!-- Details -->


<div class="col-md-6">


<div class="card shadow info-card">


<div class="card-body">



<h2>

<?php echo $row['name']; ?>

</h2>




<hr>



<h5>
📍 City
</h5>

<p>

<?php echo $row['city']; ?>

</p>



<h5>
💰 Price
</h5>

<p>

₹<?php echo $row['price']; ?>

</p>




<h5>
👤 Gender
</h5>


<p>

<?php echo $row['gender']; ?>

</p>




<h5>
⭐ Rating
</h5>


<p>

<?php echo $row['rating']; ?>

</p>





<h5>
📞 Contact
</h5>


<p>

9876543210

</p>





<a href="interested.php?id=<?php echo $row['id']; ?>"
class="btn btn-success w-100 mb-2">

I'm Interested ❤️

</a>




<a href="tel:9876543210"
class="btn btn-primary w-100">

Call Owner 📞

</a>




</div>


</div>



</div>



</div>



</div>




</body>


</html>