<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>My Applications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>My Applications</h2>

<table class="table table-bordered">

<tr>

<th>College</th>
<th>Course</th>
<th>Status</th>

</tr>

<tr>

<td>Delhi Institute of Technology</td>
<td>BCA</td>
<td><span class="badge bg-success">Approved</span></td>

</tr>

</table>

<a href="dashboard.php" class="btn btn-primary">
Back
</a>

</div>

</body>

</html>