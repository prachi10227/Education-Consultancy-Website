<?php
session_start();
include("../includes/db.php");

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM colleges WHERE id=$id");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
$college=$_POST['college'];
$course=$_POST['course'];
$fees=$_POST['fees'];
$duration=$_POST['duration'];
$eligibility=$_POST['eligibility'];
$image=$_POST['image'];
$description=$_POST['description'];

mysqli_query($conn,"UPDATE colleges SET

college_name='$college',
course='$course',
fees='$fees',
duration='$duration',
eligibility='$eligibility',
image='$image',
description='$description'

WHERE id=$id");

header("Location: colleges.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit College</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Edit College</h2>

<form method="POST">

<input class="form-control mb-3" name="college" value="<?php echo $row['college_name']; ?>">

<input class="form-control mb-3" name="course" value="<?php echo $row['course']; ?>">

<input class="form-control mb-3" name="fees" value="<?php echo $row['fees']; ?>">

<input class="form-control mb-3" name="duration" value="<?php echo $row['duration']; ?>">

<input class="form-control mb-3" name="eligibility" value="<?php echo $row['eligibility']; ?>">

<input class="form-control mb-3" name="image" value="<?php echo $row['image']; ?>">

<textarea class="form-control mb-3" name="description"><?php echo $row['description']; ?></textarea>

<button class="btn btn-primary" name="update">Update</button>

</form>

</div>

</body>
</html>