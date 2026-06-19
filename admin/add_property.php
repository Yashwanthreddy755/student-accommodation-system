<?php

session_start();

include("../config.php");


if(!isset($_SESSION['admin']))
{
    header("Location: admin_login.php");
    exit();
}



if(isset($_POST['add']))
{

$name = $_POST['name'];
$city = $_POST['city'];
$price = $_POST['price'];
$gender = $_POST['gender'];
$rating = $_POST['rating'];
$phone = $_POST['phone'];
$status = $_POST['status'];



// Image Upload

$image = $_FILES['image']['name'];

$tmp_name = $_FILES['image']['tmp_name'];


$upload_path = "../uploads/".$image;


move_uploaded_file($tmp_name,$upload_path);




// Insert data


$sql = "INSERT INTO properties
(name,city,price,gender,rating,image,phone,status)

VALUES

('$name',
'$city',
'$price',
'$gender',
'$rating',
'$image',
'$phone',
'$status')";



if(mysqli_query($conn,$sql))
{

echo "<script>

alert('Property Added Successfully');

window.location='view_properties.php';

</script>";

}

else
{

echo "Error";

}


}

?>



<!DOCTYPE html>

<html>


<head>

<title>Add Property</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<div class="container mt-5">


<h2>Add Property</h2>



<form method="POST" enctype="multipart/form-data">


<input type="text"
name="name"
class="form-control mb-3"
placeholder="Property Name"
required>


<input type="text"
name="city"
class="form-control mb-3"
placeholder="City"
required>


<input type="number"
name="price"
class="form-control mb-3"
placeholder="Price"
required>



<select name="gender"
class="form-control mb-3">

<option>Male</option>

<option>Female</option>

</select>



<input type="text"
name="rating"
class="form-control mb-3"
placeholder="Rating">



<input type="text"
name="phone"
class="form-control mb-3"
placeholder="Owner Phone">



<select name="status"
class="form-control mb-3">


<option>Available</option>

<option>Not Available</option>


</select>




<input type="file"
name="image"
class="form-control mb-3"
required>



<button name="add"
class="btn btn-success">

Add Property

</button>



</form>


</div>


</body>


</html>