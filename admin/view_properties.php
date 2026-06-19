<?php

session_start();

include("../config.php");


if(!isset($_SESSION['admin']))
{
    header("Location: admin_login.php");
    exit();
}


$sql="SELECT * FROM properties";

$result=mysqli_query($conn,$sql);

?>


<!DOCTYPE html>
<html>

<head>

<title>
View Properties
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<div class="container mt-5">


<h2>
All Properties
</h2>


<table class="table table-bordered">


<tr>

<th>ID</th>
<th>Name</th>
<th>City</th>
<th>Price</th>
<th>Gender</th>
<th>Rating</th>
<th>Action</th>

</tr>



<?php

while($row=mysqli_fetch_assoc($result))
{


?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['name']; ?>
</td>


<td>
<?php echo $row['city']; ?>
</td>


<td>
₹<?php echo $row['price']; ?>
</td>


<td>
<?php echo $row['gender']; ?>
</td>


<td>
<?php echo $row['rating']; ?>
</td>


<td>


<a href="edit_property.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>



<a href="delete_property.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm">

Delete

</a>


</td>


</tr>


<?php

}

?>


</table>


</div>


</body>

</html>