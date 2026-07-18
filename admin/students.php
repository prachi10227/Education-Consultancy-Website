<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$search = "";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT * FROM students
            WHERE name LIKE '%$search%'
            OR email LIKE '%$search%'
            ORDER BY id DESC";
}
else
{
    $sql = "SELECT * FROM students ORDER BY id DESC";
}

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Student Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="d-flex justify-content-between">

<h2>Student Management</h2>

<a href="dashboard.php" class="btn btn-secondary">
Dashboard
</a>

</div>

<br>

<form method="GET">

<div class="input-group mb-4">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by Name or Email"
value="<?php echo $search; ?>">

<button class="btn btn-primary">
Search
</button>

</div>

</form>

<table class="table table-bordered table-hover shadow bg-white">

<tr class="table-dark">

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Course</th>
<th>City</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['course']; ?></td>

<td><?php echo $row['city']; ?></td>

<td>

<a
href="delete_student.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this student?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>