<!DOCTYPE html>
<html>
<head>

<title>Student Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:url('uploads/dashboard.jpg');
    background-size:cover;
    background-position:center;
    height:100vh;
}

.login-box{
    width:400px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,0.3);
}

.overlay{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:rgba(0,0,0,0.4);
}

</style>

</head>

<body>

<div class="overlay">

<div class="login-box">

<h2 class="text-center mb-4">
Student Login
</h2>

<form method="POST">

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

<button name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

<br>

<p class="text-center">

Don't have an account?

<a href="signup.php">
Register Here
</a>

</p>

</div>

</div>

</body>
</html>