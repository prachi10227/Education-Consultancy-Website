<?php
include 'includes/db.php';

$msg = "";

if(isset($_POST['send']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $subject = mysqli_real_escape_string($conn,$_POST['subject']);
    $message = mysqli_real_escape_string($conn,$_POST['message']);

    $sql = "INSERT INTO contact(name,email,subject,message)
            VALUES('$name','$email','$subject','$message')";

    if(mysqli_query($conn,$sql))
    {
        $msg = "<div class='alert alert-success'>
                    Thank you! Your message has been sent successfully.
                </div>";
    }
    else
    {
        $msg = "<div class='alert alert-danger'>
                    Error: ".$conn->error."
                </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Contact Us | EduNest</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
}

.contact-box{
    background:white;
    padding:40px;
    border-radius:15px;
    margin-top:40px;
}

footer{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="index.php">
EduNest
</a>

<button class="navbar-toggler" type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="colleges.php">Colleges</a>
</li>

<li class="nav-item">
<a class="nav-link" href="register.php">Register</a>
</li>

<li class="nav-item">
<a class="nav-link" href="login.php">Login</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="contact.php">Contact</a>
</li>

</ul>

</div>

</div>

</nav>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="contact-box shadow">

<h2 class="text-center mb-4">
Contact Us
</h2>

<?php echo $msg; ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Subject</label>
<input type="text" name="subject" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Message</label>
<textarea name="message" rows="5" class="form-control" required></textarea>
</div>

<button type="submit" name="send" class="btn btn-primary w-100">
Send Message
</button>

</form>

</div>

</div>

</div>

</div>

<footer>
<p>© 2026 EduNest | All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>