<?php
session_start();
include("config.php");

$user_id = $_SESSION['user_id'];

$sql = "SELECT properties.*
FROM interested_properties
JOIN properties
ON interested_properties.property_id = properties.id
WHERE user_id='$user_id'";

$result = mysqli_query($conn,$sql);

?>

<h2>My Interested Properties</h2>

<table border="1">

<tr>
<th>Name</th>
<th>City</th>
<th>Price</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td>
<?php echo $row['name']; ?>
</td>

<td>
<?php echo $row['city']; ?>
</td>

<td>
₹<?php echo $row['price']; ?>
</td>

</tr>

<?php
}
?>

</table>