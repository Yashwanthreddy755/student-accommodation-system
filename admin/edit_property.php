<?php

session_start();

include("../config.php");


if(!isset($_SESSION['admin']))
{
    header("Location: admin_login.php");
    exit();
}



$id=$_GET['id'];



$result=mysqli_query($conn,
"SELECT * FROM properties WHERE id='$id'");


$row=mysqli_fetch_assoc($result);





if(isset($_POST['update']))
{


$name=$_POST['name'];
$city=$_POST['city'];
$price=$_POST['price'];
$gender=$_POST['gender'];
$rating=$_POST['rating'];



$image=$row['image'];



if($_FILES['image']['name']!="")
{


$image=$_FILES['image']['name'];

$tmp=$_FILES['image']['tmp_name'];


move_uploaded_file($tmp,"../uploads/".$image);


}



$sql="UPDATE properties SET

name='$name',
city='$city',
price='$price',
gender='$gender',
rating='$rating',
image='$image'


WHERE id='$id'";



mysqli_query($conn,$sql);



echo "<script>

alert('Updated Successfully');

window.location='view_properties.php';

</script>";



}


?>



<!DOCTYPE html>

<html>

<head>

<title>Edit Property</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<div class="container mt-5">


<h2>Edit Property</h2>


<form method="POST" enctype="multipart/form-data">



<input class="form-control mb-3"
name="name"
value="<?php echo $row['name']; ?>">



<input class="form-control mb-3"
name="city"
value="<?php echo $row['city']; ?>">



<input class="form-control mb-3"
name="price"
value="<?php echo $row['price']; ?>">



<input class="form-control mb-3"
name="gender"
value="<?php echo $row['gender']; ?>">



<input class="form-control mb-3"
name="rating"
value="<?php echo $row['rating']; ?>">



<img src="../uploads/<?php echo $row['image']; ?>"
width="200"
class="mb-3">



<input type="file"
name="image"
class="form-control mb-3">



<button name="update"
class="btn btn-success">

Update

</button>



</form>


</div>


</body>

</html>