<?php
include("config.php");

if(isset($_POST['signup']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];

    $sql = "INSERT INTO users(name,email,password,phone)
            VALUES('$name','$email','$password','$phone')";

    mysqli_query($conn,$sql);

    echo "<div class='alert alert-success'>Registration Successful!</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2>User Registration</h2>

    <form method="POST">

        <input type="text"
               name="name"
               class="form-control mb-3"
               placeholder="Enter Name"
               required>

        <input type="email"
               name="email"
               class="form-control mb-3"
               placeholder="Enter Email"
               required>

        <input type="password"
               name="password"
               class="form-control mb-3"
               placeholder="Enter Password"
               required>

        <input type="text"
               name="phone"
               class="form-control mb-3"
               placeholder="Enter Phone"
               required>

        <button type="submit"
                name="signup"
                class="btn btn-success">
            Register
        </button>

    </form>

</div>

</body>
</html>