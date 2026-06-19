<?php

session_start();

include("../config.php");


if(isset($_POST['login']))
{

    $username = $_POST['username'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM admin 
            WHERE username='$username' 
            AND password='$password'";


    $result = mysqli_query($conn,$sql);


    if(mysqli_num_rows($result) > 0)
    {

        $_SESSION['admin'] = $username;

        header("Location: dashboard.php");
        exit();

    }
    else
    {

        echo "<script>
        alert('Invalid Admin Login');
        </script>";

    }

}

?>


<!DOCTYPE html>
<html>

<head>

<title>Admin Login</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body>


<div class="container mt-5">


<div class="col-md-4 mx-auto">


<h2 class="text-center mb-4">
Admin Login
</h2>



<form method="POST">


<input type="text"
name="username"
class="form-control mb-3"
placeholder="Username"
required>



<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>



<button type="submit"
name="login"
class="btn btn-primary w-100">

Login

</button>



</form>


</div>


</div>



</body>

</html>