<?php

include("config.php");


$search=$_POST['search'];


$sql="SELECT * FROM properties 
WHERE city LIKE '%$search%' 
OR name LIKE '%$search%'";


$result=mysqli_query($conn,$sql);



while($row=mysqli_fetch_assoc($result))

{


?>

<div class="col-md-4 mb-4">


<div class="card shadow">


<img src="uploads/<?php echo $row['image']; ?>"
class="card-img-top"
height="220">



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

⭐ <?php echo $row['rating']; ?>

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