<?php
session_start();
include("../includes/db.php");

if(isset($_POST['save']))
{
$college=$_POST['college'];
$course=$_POST['course'];
$fees=$_POST['fees'];
$duration=$_POST['duration'];
$eligibility=$_POST['eligibility'];
$image=$_POST['image'];
$description=$_POST['description'];

mysqli_query($conn,"INSERT INTO colleges
(college_name,course,fees,duration,eligibility,image,description)
VALUES
('$college','$course','$fees','$duration','$eligibility','$image','$description')");

header("Location: colleges.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add College</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Add College</h2>

<form method="POST">

<input class="form-control mb-3" name="college" placeholder="College Name" required>

<input class="form-control mb-3" name="course" placeholder="Course" required>

<input class="form-control mb-3" name="fees" placeholder="Fees" required>

<input class="form-control mb-3" name="duration" placeholder="Duration" required>

<input class="form-control mb-3" name="eligibility" placeholder="Eligibility" required>

<input class="form-control mb-3" name="image" placeholder="Image URL" required>

<textarea class="form-control mb-3" name="description" placeholder="Description"></textarea>

<button class="btn btn-success" name="save">Save</button>

</form>

</div>

</body>
</html>