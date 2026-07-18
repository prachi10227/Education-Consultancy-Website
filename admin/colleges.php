<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM colleges");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Colleges</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Manage Colleges</h2>

<a href="add_college.php" class="btn btn-success mb-3">Add College</a>

<table class="table table-bordered table-hover">

<tr>
<th>ID</th>
<th>College</th>
<th>Course</th>
<th>Fees</th>
<th>Duration</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['college_name']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['fees']; ?></td>
<td><?php echo $row['duration']; ?></td>

<td>

<a href="edit_college.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="delete_college.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Delete this college?');">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>