<?php
include 'includes/db.php';

$message = "";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $course = $_POST['course'];
    $city = $_POST['city'];

    $sql = "INSERT INTO students(name,email,phone,password,course,city)
            VALUES('$name','$email','$phone','$password','$course','$city')";

    if(mysqli_query($conn,$sql))
    {
        $message = "<div class='alert alert-success'>Registration Successful!</div>";
    }
    else
    {
        $message = "<div class='alert alert-danger'>".$conn->error."</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Student Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.card{
    margin-top:50px;
    border-radius:15px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-primary">
<div class="container">
<a class="navbar-brand" href="index.php">
CollegePoint
</a>
</div>
</nav>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow p-4">

<h2 class="text-center mb-4">
Student Registration
</h2>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label>Name</label>

<input type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Phone</label>

<input type="text"
name="phone"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Course Interested</label>

<select name="course" class="form-select">

<option>BCA</option>
<option>BBA</option>
<option>B.Tech</option>
<option>MCA</option>
<option>MBA</option>

</select>

</div>

<div class="mb-3">

<label>City</label>

<input type="text"
name="city"
class="form-control"
required>

</div>

<button class="btn btn-primary w-100"
name="register">

Register

</button>

</form>

<br>

<p class="text-center">

Already Registered?

<a href="login.php">

Login Here

</a>

</p>

</div>

</div>

</div>

</div>

</body>
</html>