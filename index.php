<?php

session_start();

include("config.php");


if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}



$sql="SELECT * FROM properties";

$result=mysqli_query($conn,$sql);

?>


<!DOCTYPE html>

<html>


<head>


<title>
Student Accommodation
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<style>


.hero
{
background:#0d6efd;
color:white;
padding:50px;
border-radius:15px;
margin-bottom:30px;
}



.card img
{
height:220px;
object-fit:cover;
}



.card
{
transition:0.3s;
}



.card:hover
{
transform:scale(1.03);
}



footer
{
background:#222;
color:white;
padding:20px;
margin-top:40px;
}


</style>


</head>




<body>



<!-- Navbar -->


<nav class="navbar navbar-expand-lg navbar-dark bg-primary">


<div class="container">


<a class="navbar-brand">

Student Accommodation

</a>




<div>


Welcome

<b>
<?php echo $_SESSION['user_name']; ?>
</b>



<a href="student_dashboard.php"
class="btn btn-warning btn-sm ms-2">

Dashboard

</a>



<a href="my_interests.php"
class="btn btn-light btn-sm ms-2">

My Interests

</a>



<a href="logout.php"
class="btn btn-danger btn-sm">

Logout

</a>



</div>


</div>


</nav>







<div class="container mt-4">





<!-- Hero -->


<div class="hero text-center">


<h1>
Find Your Perfect Student Stay
</h1>


<p>
Affordable PG and Accommodation Near You
</p>


</div>







<!-- AJAX Search -->


<div class="row mb-4">


<div class="col-md-12">


<input type="text"
id="search"
class="form-control"
placeholder="Search Property or City">


</div>


</div>








<h2 class="mb-4">

Available Properties

</h2>







<!-- Property Cards -->


<div class="row" id="propertyData">



<?php


while($row=mysqli_fetch_assoc($result))

{


?>



<div class="col-md-4 mb-4">



<div class="card shadow">





<img src="uploads/<?php echo $row['image']; ?>"
class="card-img-top">






<div class="card-body">



<h4>

<?php echo $row['name']; ?>

</h4>




<p>

📍 <?php echo $row['city']; ?>

</p>




<p>

💰 ₹<?php echo $row['price']; ?>

</p>




<p>

👤 <?php echo $row['gender']; ?>

</p>




<p>

⭐ <?php echo $row['rating']; ?>

</p>




<p>

Status:

<span class="badge bg-success">

<?php echo $row['status']; ?>

</span>


</p>




<a href="property.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary w-100">

View Details

</a>




</div>



</div>




</div>




<?php

}

?>




</div>




</div>







<!-- Footer -->


<footer class="text-center">


<h5>
Student Accommodation
</h5>


<p>
Find safe and affordable rooms for students.
</p>


<p>
© 2026 All Rights Reserved
</p>


</footer>








<!-- AJAX SCRIPT -->


<script>


document.getElementById("search")
.addEventListener("keyup",function(){


let search=this.value;



let xhr=new XMLHttpRequest();



xhr.open("POST","search.php",true);



xhr.setRequestHeader(
"Content-type",
"application/x-www-form-urlencoded"
);



xhr.onload=function()
{

document.getElementById("propertyData")
.innerHTML=this.responseText;


}



xhr.send("search="+search);



});



</script>





</body>


</html>