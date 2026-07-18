<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}

$id = $_SESSION['student_id'];

$result = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<title>My Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h2>My Profile</h2>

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

<a href="dashboard.php" class="btn btn-primary">
Back to Dashboard
</a>

</div>

</div>

</body>
</html>