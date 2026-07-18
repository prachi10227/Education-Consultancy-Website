<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$student=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM students"));
$college=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM colleges"));
$message=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM contact"));
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f4;
}

.sidebar{
    background:#212529;
    min-height:100vh;
}

.sidebar h3{
    color:white;
    padding:20px;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:15px;
}

.sidebar a:hover{
    background:#0d6efd;
}

.card{
    border:none;
    border-radius:15px;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar">

<h3>College Dream</h3>

<a href="dashboard.php">Dashboard</a>

<a href="students.php">Students</a>

<a href="colleges.php">Colleges</a>

<a href="messages.php">Messages</a>

<a href="logout.php">Logout</a>

</div>

<div class="col-md-10">

<nav class="navbar navbar-light bg-white shadow">

<div class="container-fluid">

<h4>Welcome <?php echo $_SESSION['admin']; ?></h4>

</div>

</nav>

<div class="container mt-4">

<div class="row">

<div class="col-md-4">

<div class="card bg-primary text-white p-4 shadow">

<h2><?php echo $student; ?></h2>

<h5>Total Students</h5>

</div>

</div>

<div class="col-md-4">

<div class="card bg-success text-white p-4 shadow">

<h2><?php echo $college; ?></h2>

<h5>Total Colleges</h5>

</div>

</div>

<div class="col-md-4">

<div class="card bg-warning text-dark p-4 shadow">

<h2><?php echo $message; ?></h2>

<h5>Total Messages</h5>

</div>

</div>

</div>

<br>

<div class="card shadow">

<div class="card-header bg-dark text-white">

Quick Actions

</div>

<div class="card-body">

<a href="add_college.php" class="btn btn-success">
Add College
</a>

<a href="students.php" class="btn btn-primary">
View Students
</a>

<a href="messages.php" class="btn btn-warning">
View Messages
</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>