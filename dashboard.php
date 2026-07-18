<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}

$id = $_SESSION['student_id'];

$sql = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.sidebar{
    background:#0d6efd;
    min-height:100vh;
    color:white;
    padding:20px;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
}

.sidebar a:hover{
    background:white;
    color:#0d6efd;
}

.card{
    border:none;
    border-radius:15px;
}

.profile-box{
    background:white;
    padding:25px;
    border-radius:15px;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-3 sidebar">

<h2>EduNest</h2>
<hr>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="profile.php">👤 My Profile</a>
<a href="applications.php">🎓 My Applications</a>
<a href="contact.php">📞 Contact Us</a>
<a href="logout.php">🚪 Logout</a>

</div>

<div class="col-md-9">

<div class="p-4">

<h2>

Welcome,
<?php echo $row['name']; ?>

</h2>

<hr>

<div class="row">

<div class="col-md-3">

<div class="card shadow text-center p-4">

<h3>1</h3>

<p>Applications</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center p-4">

<h3>3</h3>

<p>Saved Colleges</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center p-4">

<h3>5</h3>

<p>Notifications</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center p-4">

<h3>1</h3>

<p>Profile</p>

</div>

</div>

</div>

<br>

<div class="profile-box shadow">

<h3>Student Information</h3>

<hr>

<table class="table">

<tr>
<th>Name</th>
<td><?php echo $row['name']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo $row['email']; ?></td>
</tr>

<tr>
<th>Phone</th>
<td><?php echo $row['phone']; ?></td>
</tr>

<tr>
<th>Course</th>
<td><?php echo $row['course']; ?></td>
</tr>

<tr>
<th>City</th>
<td><?php echo $row['city']; ?></td>
</tr>

</table>

</div>

</div>

</div>

</div>

</div>

</body>

</html>