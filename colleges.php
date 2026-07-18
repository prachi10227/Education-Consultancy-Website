<?php
include 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Colleges |EduNest</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.card{
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    height:220px;
    object-fit:cover;
}

footer{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
}

.search-box{
    max-width:700px;
    margin:auto;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">
EduNest
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="colleges.php">Colleges</a>
</li>

<li class="nav-item">
<a class="nav-link" href="register.php">Register</a>
</li>

<li class="nav-item">
<a class="nav-link" href="login.php">Login</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contact.php">Contact</a>
</li>

</ul>

</div>

</div>

</nav>

<div class="container mt-5">

<h1 class="text-center mb-4">
Explore Colleges
</h1>

<!-- Search Form -->

<div class="search-box mb-5">

<form method="GET">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by College Name or Course..."
value="<?php if(isset($_GET['search'])) echo htmlspecialchars($_GET['search']); ?>">

<button class="btn btn-primary">
Search
</button>

</div>

</form>

</div>

<div class="row">

<?php

if(isset($_GET['search']) && $_GET['search']!="")
{
    $search=mysqli_real_escape_string($conn,$_GET['search']);

    $sql="SELECT * FROM colleges
          WHERE college_name LIKE '%$search%'
          OR course LIKE '%$search%'
          ORDER BY college_name";
}
else
{
    $sql="SELECT * FROM colleges ORDER BY college_name";
}

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<img src="<?php echo $row['image']; ?>" class="card-img-top">

<div class="card-body">

<h4>

<?php echo $row['college_name']; ?>

</h4>

<p>

<strong>Course:</strong>

<?php echo $row['course']; ?>

</p>

<p>

<strong>Fees:</strong>

<?php echo $row['fees']; ?>

</p>

<p>

<strong>Duration:</strong>

<?php echo $row['duration']; ?>

</p>

<p>

<strong>Eligibility:</strong>

<?php echo $row['eligibility']; ?>

</p>

<p>

<?php echo $row['description']; ?>

</p>

<!-- Apply through your consultancy -->
<a href="register.php" class="btn btn-primary w-100">
    Apply Through EduNest
</a>

<!-- Official College Website -->
<a href="<?php echo $row['website']; ?>"
   target="_blank"
   class="btn btn-success w-100 mt-2">
    Official Website
</a>

<!-- Official Admission Page -->
<a href="<?php echo $row['admission_link']; ?>"
   target="_blank"
   class="btn btn-danger w-100 mt-2">
    Official Admission
</a>

</div>

</div>

</div>


<?php
}

}
else
{
?>

<div class="col-12">

<div class="alert alert-warning text-center">

<h4>No colleges found.</h4>

<p>Try searching with another college name or course.</p>

</div>

</div>

<?php
}

?>

</div>

</div>

<footer>

<p>© 2026 EduNest | All Rights Reserved</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>