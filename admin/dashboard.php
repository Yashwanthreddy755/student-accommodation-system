<?php

session_start();


if(!isset($_SESSION['admin']))
{
    header("Location: admin_login.php");
    exit();
}

?>


<!DOCTYPE html>
<html>

<head>

<title>
Admin Dashboard
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<div class="container mt-5">


<h2>
Welcome Admin
</h2>


<p>
Login User:
<?php echo $_SESSION['admin']; ?>
</p>





<a href="add_property.php" 
class="btn btn-success">

Add Property

</a>


<a href="logout.php"
class="btn btn-danger">

Logout

</a>



</div>



</body>

</html>